<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\AdminCode;
use App\Models\User;
use App\Models\Member;
use App\Services\JwtService;
use App\Services\LocalUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthApiController extends Controller
{
    public function __construct(
        private JwtService $jwt,
        private LocalUploadService $uploads
    ) {
    }

    public function register(Request $request): JsonResponse
    {
        $gymName = trim((string) $request->input('gymName', ''));
        $ownerName = trim((string) $request->input('ownerName', ''));
        $mobile = trim((string) $request->input('mobile', ''));
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');
        $appliedOwnerReferralCode = strtoupper(trim((string) $request->input('appliedOwnerReferralCode', '')));
        $adminCodeStr = strtoupper(trim((string) $request->input('adminCode', '')));

        if ($gymName === '' || $ownerName === '' || $password === '') {
            return response()->json(['message' => 'Gym name, owner name, and password are required.'], 400);
        }

        if (! preg_match('/^\+91[0-9]{10}$/', $mobile)) {
            return response()->json(['message' => 'Invalid mobile number format. Must be +91 followed by 10 digits.'], 400);
        }

        if (User::query()->where('mobile', $mobile)->exists()) {
            return response()->json(['message' => 'User with this mobile already exists'], 400);
        }

        if ($email !== '' && User::query()->where('email', $email)->exists()) {
            return response()->json(['message' => 'User with this email already exists'], 400);
        }

        $isFreeTrial = false;
        $appliedAdminCode = null;
        if ($adminCodeStr !== '') {
            $codeRecord = AdminCode::query()->where('code', $adminCodeStr)->first();
            if (! $codeRecord) {
                return response()->json(['message' => 'Invalid Admin Code.'], 400);
            }
            if ($codeRecord->is_used) {
                return response()->json(['message' => 'This Admin Code has already been used.'], 400);
            }
            $isFreeTrial = true;
            $appliedAdminCode = $codeRecord->code;
        }

        $paymentProofUrl = null;
        $identityProofUrl = null;

        if (! $isFreeTrial) {
            if (! $request->hasFile('paymentProof') || ! $request->hasFile('identityProof')) {
                return response()->json(['message' => 'Payment and Identity proofs are required unless using an Admin Code.'], 400);
            }

            $request->validate([
                'paymentProof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:'.config('gymbuds.max_upload_kb', 5120),
                'identityProof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:'.config('gymbuds.max_upload_kb', 5120),
            ]);

            $paymentProofUrl = $this->uploads->store($request->file('paymentProof'), 'payments');
            $identityProofUrl = $this->uploads->store($request->file('identityProof'), 'identity');
        }

        $referredByOwnerId = null;
        if ($appliedOwnerReferralCode !== '') {
            $referrer = User::query()
                ->where('owner_referral_code', $appliedOwnerReferralCode)
                ->where('role', 'owner')
                ->first();
            if (! $referrer) {
                return response()->json(['message' => 'Invalid Owner Referral Code.'], 400);
            }
            $referredByOwnerId = $referrer->id;
        }

        $ownerReferralCode = $this->generateUniqueOwnerReferralCode();

        $user = User::query()->create([
            'role' => 'owner',
            'gym_name' => $gymName,
            'owner_name' => $ownerName,
            'mobile' => $mobile,
            'email' => $email !== '' ? $email : null,
            'password' => Hash::make($password),
            'payment_proof_url' => $paymentProofUrl,
            'identity_proof_url' => $identityProofUrl,
            'status' => 'pending',
            'owner_referral_code' => $ownerReferralCode,
            'referred_by_owner_id' => $referredByOwnerId,
            'is_free_trial' => $isFreeTrial,
            'applied_admin_code' => $appliedAdminCode,
        ]);

        return response()->json([
            'message' => 'Registration successful. Waiting for admin approval.',
            'userId' => (string) $user->id,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $loginId = trim((string) ($request->input('identifier') ?: $request->input('mobile', '')));
        $password = (string) $request->input('password', '');

        if ($loginId === '' || $password === '') {
            return response()->json(['message' => 'Email or Mobile and password are required'], 400);
        }

        $user = User::query()
            ->where('mobile', $loginId)
            ->orWhere('email', $loginId)
            ->first();

        if (! $user) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($user->role === 'owner' && $user->status !== 'approved') {
            return response()->json(['message' => "Your account is currently: {$user->status}. Please wait for admin approval."], 403);
        }

        if (! Hash::check($password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $ttl = (int) config('gymbuds.jwt_ttl_days', 30) * 86400;
        $token = $this->jwt->sign([
            'userId' => (string) $user->id,
            'role' => $user->role,
            'gymName' => $user->gym_name,
        ], $ttl);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => (string) $user->id,
                'role' => $user->role,
                'gymName' => $user->gym_name,
                'ownerName' => $user->owner_name,
            ],
        ]);
    }

    public function memberLogin(Request $request): JsonResponse
    {
        $memberToken = strtoupper(trim((string) $request->input('memberToken', '')));
        if ($memberToken === '') {
            return response()->json(['message' => 'Member Token is required'], 400);
        }

        $member = Member::query()->with('gym')->where('member_token', $memberToken)->first();
        if (! $member) {
            return response()->json(['message' => 'Invalid Member Token'], 401);
        }

        $ttl = (int) config('gymbuds.jwt_ttl_days', 30) * 86400;
        $token = $this->jwt->sign([
            'userId' => (string) $member->id,
            'gymId' => (string) $member->gym_id,
            'role' => 'member',
        ], $ttl);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'member' => [
                'id' => (string) $member->id,
                'name' => $member->name,
                'gymName' => $member->gym?->gym_name ?? 'Your Gym',
            ],
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $payload = $request->attributes->get('auth_payload');

        return response()->json(['role' => $payload['role']]);
    }

    public function validateAdminCode(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Code is required'], 400);
        }

        $record = AdminCode::query()->where('code', $code)->first();
        if (! $record) {
            return response()->json(['valid' => false, 'message' => 'Code is not valid.']);
        }
        if ($record->is_used) {
            return response()->json(['valid' => false, 'message' => 'Code has already been used.']);
        }

        return response()->json(['valid' => true, 'message' => 'Code is valid and available!']);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        if ($email === '') {
            return response()->json(['message' => 'Email is required'], 400);
        }

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            return response()->json(['message' => 'User with this email not found'], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $user->reset_otp = $otp;
        $user->reset_otp_expiry = now()->addMinutes(10);
        $user->save();

        Mail::to($email)->send(new PasswordResetOtpMail($otp));

        return response()->json(['message' => 'OTP sent to email successfully']);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        $otp = trim((string) $request->input('otp', ''));

        if ($email === '' || $otp === '') {
            return response()->json(['message' => 'Email and OTP are required'], 400);
        }

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if (! $user->reset_otp || ! hash_equals((string) $user->reset_otp, $otp)) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        if (! $user->reset_otp_expiry || $user->reset_otp_expiry->isPast()) {
            return response()->json(['message' => 'OTP has expired'], 400);
        }

        $resetToken = $this->jwt->sign([
            'userId' => (string) $user->id,
            'role' => $user->role,
            'isResetToken' => true,
        ], 900);

        $user->reset_otp = null;
        $user->reset_otp_expiry = null;
        $user->save();

        return response()->json([
            'message' => 'OTP verified successfully',
            'resetToken' => $resetToken,
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $resetToken = (string) $request->input('resetToken', '');
        $newPassword = (string) $request->input('newPassword', '');

        if ($resetToken === '' || $newPassword === '') {
            return response()->json(['message' => 'Reset token and new password are required'], 400);
        }

        $decoded = $this->jwt->verify($resetToken);
        if (! $decoded || empty($decoded['isResetToken'])) {
            return response()->json(['message' => 'Invalid or expired reset token'], 401);
        }

        $user = User::query()->find($decoded['userId']);
        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json(['message' => 'Password reset successful']);
    }

    private function generateUniqueOwnerReferralCode(): string
    {
        for ($i = 0; $i < 10; $i++) {
            $code = 'OWNER-'.strtoupper(bin2hex(random_bytes(4)));
            if (! User::query()->where('owner_referral_code', $code)->exists()) {
                return $code;
            }
        }

        return 'OWNER-'.strtoupper(bin2hex(random_bytes(6)));
    }
}
