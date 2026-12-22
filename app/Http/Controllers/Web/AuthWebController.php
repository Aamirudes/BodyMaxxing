<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\AdminCode;
use App\Models\Member;
use App\Models\Setting;
use App\Models\User;
use App\Services\LocalUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthWebController extends Controller
{
    public function __construct(private LocalUploadService $uploads)
    {
    }

    public function welcome(): View
    {
        return view('welcome-gymbuds');
    }

    public function showLogin(): View
    {
        return view('auth.login', ['isAdmin' => false]);
    }

    public function showAdminLogin(): View
    {
        return view('auth.login', ['isAdmin' => true]);
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginId = trim($request->input('identifier'));
        $isAdminPortal = $request->boolean('is_admin');

        $user = User::query()
            ->where('mobile', $loginId)
            ->orWhere('email', $loginId)
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return back()->withInput()->with('error', 'Invalid credentials.');
        }

        if ($isAdminPortal && $user->role !== 'admin') {
            return back()->withInput()->with('error', 'This account does not have admin access.');
        }

        if (! $isAdminPortal && $user->role === 'owner' && $user->status !== 'approved') {
            return back()->withInput()->with('error', "Your account is currently: {$user->status}. Please wait for admin approval.");
        }

        $request->session()->regenerate();
        $request->session()->put('gymbuds_role', $user->role);
        $request->session()->put('gymbuds_entity_id', $user->id);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->syncLockStatus()) {
            return redirect()->route('owner.renew');
        }

        return redirect()->route('owner.dashboard');
    }

    public function showRegister(): View
    {
        $settings = Setting::current();

        return view('auth.register', [
            'settings' => $settings,
            'upiLink' => $settings->buildUpiLink((int) $settings->monthly_fee),
        ]);
    }

    public function sendRegistrationOtp(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email|max:160']);
        $email = strtolower(trim((string) $request->input('email')));

        if (User::query()->where('email', $email)->exists()) {
            return response()->json(['ok' => false, 'message' => 'An account with this email already exists.'], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $request->session()->put('reg_otp_code', $otp);
        $request->session()->put('reg_otp_email', $email);
        $request->session()->put('reg_otp_expires', now()->addMinutes(10)->timestamp);
        $request->session()->forget('reg_otp_verified_email');

        try {
            Mail::to($email)->send(new PasswordResetOtpMail($otp));
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Could not send OTP email right now. Please check email address or try again.',
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => "6-digit OTP sent to {$email}.",
        ]);
    }

    public function verifyRegistrationOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:160',
            'otp' => 'required|digits:6',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $otp = trim((string) $request->input('otp'));
        $savedCode = (string) $request->session()->get('reg_otp_code', '');
        $savedEmail = (string) $request->session()->get('reg_otp_email', '');
        $expires = (int) $request->session()->get('reg_otp_expires', 0);

        if ($savedCode === '' || $savedEmail !== $email || now()->timestamp > $expires) {
            return response()->json(['ok' => false, 'message' => 'OTP expired. Please resend a new OTP.'], 422);
        }
        if (! hash_equals($savedCode, $otp)) {
            return response()->json(['ok' => false, 'message' => 'Incorrect OTP code. Please check and try again.'], 422);
        }

        $request->session()->put('reg_otp_verified_email', $email);
        $request->session()->forget(['reg_otp_code', 'reg_otp_expires']);

        return response()->json([
            'ok' => true,
            'verified' => true,
            'message' => 'Email verified successfully!',
        ]);
    }

    private function normalizeIndianMobile(string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }
        if (strlen($digits) !== 10) {
            return null;
        }

        return '+91'.$digits;
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'gym_name' => 'required|string|max:120',
            'owner_name' => 'required|string|max:120',
            'mobile' => 'required|string|max:24',
            'email' => 'nullable|email|max:160',
            'password' => 'required|string|min:6',
            'admin_code' => 'nullable|string|max:40',
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $mobile = $this->normalizeIndianMobile((string) $request->input('mobile'));
        if (! $mobile) {
            return back()->withInput()->with('error', 'Please enter a valid 10-digit mobile number.');
        }

        $email = strtolower(trim((string) $request->input('email', '')));

        if (User::query()->where('mobile', $mobile)->exists()) {
            return back()->withInput()->with('error', 'An account with this mobile number already exists.');
        }

        if ($email !== '' && User::query()->where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'An account with this email already exists.');
        }

        $adminCodeStr = strtoupper(trim((string) $request->input('admin_code', '')));
        $isFreeTrial = false;
        $appliedAdminCode = null;

        if ($adminCodeStr !== '') {
            $codeRecord = AdminCode::query()->where('code', $adminCodeStr)->first();
            if (! $codeRecord) {
                return back()->withInput()->with('error', 'Invalid Admin Trial Code.');
            }
            if ($codeRecord->is_used) {
                return back()->withInput()->with('error', 'This Admin Trial Code has already been used.');
            }
            $isFreeTrial = true;
            $appliedAdminCode = $codeRecord->code;
        }

        $paymentProofUrl = null;
        if (! $isFreeTrial) {
            if (! $request->hasFile('payment_proof')) {
                return back()->withInput()->with('error', 'Please upload your payment screenshot (or enter a valid Free Trial Code).');
            }
            $paymentProofUrl = $this->uploads->store($request->file('payment_proof'), 'payments');
        }

        do {
            $ownerReferralCode = 'OWNER-'.strtoupper(bin2hex(random_bytes(4)));
        } while (User::query()->where('owner_referral_code', $ownerReferralCode)->exists());

        User::query()->create([
            'role' => 'owner',
            'gym_name' => trim($request->input('gym_name')),
            'owner_name' => trim($request->input('owner_name')),
            'mobile' => $mobile,
            'email' => $email !== '' ? $email : null,
            'password' => Hash::make($request->input('password')),
            'payment_proof_url' => $paymentProofUrl,
            'identity_proof_url' => null,
            'status' => 'pending',
            'owner_referral_code' => $ownerReferralCode,
            'referred_by_owner_id' => null,
            'is_free_trial' => $isFreeTrial,
            'applied_admin_code' => $appliedAdminCode,
        ]);

        $request->session()->forget(['reg_otp_code', 'reg_otp_email', 'reg_otp_expires', 'reg_otp_verified_email']);

        return redirect()->route('login')->with('success', 'Registration submitted! Please wait for admin approval before signing in.');
    }

    public function showMemberLogin(): View
    {
        return view('auth.member-login');
    }

    public function showMemberSignup(): View
    {
        return view('auth.member-signup');
    }

    public function sendMemberSignupOtp(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email|max:160']);
        $email = strtolower(trim((string) $request->input('email')));

        if (Member::query()->where('email', $email)->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'An account with this email already exists. Please sign in.',
            ], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $request->session()->put('member_reg_otp_code', $otp);
        $request->session()->put('member_reg_otp_email', $email);
        $request->session()->put('member_reg_otp_expires', now()->addMinutes(10)->timestamp);
        $request->session()->forget('member_reg_otp_verified_email');

        try {
            Mail::to($email)->send(new PasswordResetOtpMail($otp));
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Could not send OTP email right now. Please check the email address or try again.',
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => "6-digit OTP sent to {$email}.",
        ]);
    }

    public function verifyMemberSignupOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:160',
            'otp' => 'required|digits:6',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $otp = trim((string) $request->input('otp'));
        $savedCode = (string) $request->session()->get('member_reg_otp_code', '');
        $savedEmail = (string) $request->session()->get('member_reg_otp_email', '');
        $expires = (int) $request->session()->get('member_reg_otp_expires', 0);

        if ($savedCode === '' || $savedEmail !== $email || now()->timestamp > $expires) {
            return response()->json([
                'ok' => false,
                'message' => 'OTP expired. Please resend a new OTP.',
            ], 422);
        }
        if (! hash_equals($savedCode, $otp)) {
            return response()->json([
                'ok' => false,
                'message' => 'Incorrect OTP code. Please check and try again.',
            ], 422);
        }

        $request->session()->put('member_reg_otp_verified_email', $email);
        $request->session()->forget(['member_reg_otp_code', 'member_reg_otp_expires']);

        return response()->json([
            'ok' => true,
            'verified' => true,
            'message' => 'Email verified successfully!',
        ]);
    }

    public function memberSignup(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'password' => 'required|string|min:6',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $verifiedEmail = strtolower(trim((string) $request->session()->get('member_reg_otp_verified_email', '')));

        if ($verifiedEmail === '' || $verifiedEmail !== $email) {
            return back()->withInput()->with('error', 'Please verify your email with the 6-digit OTP before creating your account.');
        }

        if (Member::query()->where('email', $email)->exists()) {
            return back()->withInput()->with('error', 'An account with this email already exists. Please sign in.');
        }

        $phone = 'solo-'.substr(md5($email), 0, 10);

        do {
            $memberToken = 'SOLO-'.strtoupper(bin2hex(random_bytes(3)));
        } while (Member::query()->where('member_token', $memberToken)->exists());

        do {
            $referralCode = 'HOME-'.strtoupper(bin2hex(random_bytes(3)));
        } while (Member::query()->where('referral_code', $referralCode)->exists());

        $member = Member::query()->create([
            'gym_id' => null,
            'name' => trim((string) $request->input('name')),
            'whatsapp_number' => $phone,
            'email' => $email,
            'password' => Hash::make((string) $request->input('password')),
            'is_solo' => true,
            'joining_date' => now(),
            'expiry_date' => now()->addYears(10),
            'member_token' => $memberToken,
            'referral_code' => $referralCode,
            'history' => [],
            'pt_history' => [],
            'prs' => [],
        ]);

        $request->session()->forget([
            'member_reg_otp_code',
            'member_reg_otp_email',
            'member_reg_otp_expires',
            'member_reg_otp_verified_email',
        ]);

        $request->session()->regenerate();
        $request->session()->put('gymbuds_role', 'member');
        $request->session()->put('gymbuds_entity_id', $member->id);

        return redirect()->route('member.dashboard');
    }

    public function memberLogin(Request $request): RedirectResponse
    {
        // Free / Home workout user login via email or mobile + password
        if ($request->boolean('solo_login')) {
            $request->validate([
                'identifier' => 'required|string|max:160',
                'password' => 'required|string',
            ]);

            $raw = trim((string) $request->input('identifier'));
            $isEmail = filter_var($raw, FILTER_VALIDATE_EMAIL) !== false;
            $member = null;

            if ($isEmail) {
                $member = Member::query()->where('email', strtolower($raw))->first();
            } else {
                $normalized = $this->normalizeIndianMobile($raw);
                if ($normalized) {
                    $member = Member::query()->where('is_solo', true)->where('whatsapp_number', $normalized)->first();
                }
            }

            if (! $member || ! $member->password || ! Hash::check((string) $request->input('password'), $member->password)) {
                return back()->withInput()->with('error', 'Invalid email/mobile or password.');
            }

            $request->session()->regenerate();
            $request->session()->put('gymbuds_role', 'member');
            $request->session()->put('gymbuds_entity_id', $member->id);

            return redirect()->route('member.dashboard');
        }

        // Standard Gym Member Token login
        $request->validate(['member_token' => 'required|string']);
        $token = strtoupper(trim($request->input('member_token')));

        $member = Member::query()->where('member_token', $token)->first();
        if (! $member) {
            return back()->withInput()->with('error', 'Invalid Member Token. Ask your gym owner for your token, or sign up free for Home Workouts.');
        }

        $request->session()->regenerate();
        $request->session()->put('gymbuds_role', 'member');
        $request->session()->put('gymbuds_entity_id', $member->id);

        return redirect()->route('member.dashboard');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email']);
        $email = trim($request->input('email'));

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            return back()->withInput()->with('error', 'No account found with that email address.');
        }

        $otp = (string) random_int(100000, 999999);
        $user->reset_otp = $otp;
        $user->reset_otp_expiry = now()->addMinutes(10);
        $user->save();

        Mail::to($email)->send(new PasswordResetOtpMail($otp));

        $request->session()->put('reset_email', $email);

        return redirect()->route('password.verify-otp')->with('success', 'A 6-digit OTP has been sent to your email.');
    }

    public function showVerifyOtp(Request $request): View
    {
        return view('auth.verify-otp', ['email' => $request->session()->get('reset_email', '')]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $email = trim($request->input('email'));
        $otp = trim($request->input('otp'));
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! $user->reset_otp || ! hash_equals((string) $user->reset_otp, $otp)) {
            return back()->withInput()->with('error', 'Invalid OTP code.');
        }
        if (! $user->reset_otp_expiry || $user->reset_otp_expiry->isPast()) {
            return back()->withInput()->with('error', 'This OTP has expired. Please request a new one.');
        }

        $user->reset_otp = null;
        $user->reset_otp_expiry = null;
        $user->save();

        $request->session()->put('verified_reset_user_id', $user->id);

        return redirect()->route('password.reset')->with('success', 'OTP verified! Enter your new password.');
    }

    public function showResetPassword(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('verified_reset_user_id')) {
            return redirect()->route('password.forgot')->with('error', 'Please verify an OTP first.');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('verified_reset_user_id');
        if (! $userId) {
            return redirect()->route('password.forgot')->with('error', 'Reset session expired.');
        }

        $request->validate(['password' => 'required|string|min:6|confirmed']);

        $user = User::query()->find($userId);
        if (! $user) {
            return redirect()->route('password.forgot')->with('error', 'Account not found.');
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        $request->session()->forget(['verified_reset_user_id', 'reset_email']);

        return redirect()->route('login')->with('success', 'Password reset successfully! You can sign in now.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['gymbuds_role', 'gymbuds_entity_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
