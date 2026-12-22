<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminCode;
use App\Models\Member;
use App\Models\Setting;
use App\Models\User;
use App\Services\LocalUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminWebController extends Controller
{
    public function __construct(private LocalUploadService $uploads)
    {
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'pendingCount' => User::query()->where('role', 'owner')->where('status', 'pending')->count(),
            'approvedCount' => User::query()->where('role', 'owner')->where('status', 'approved')->where('is_locked', false)->count(),
            'lockedCount' => User::query()->where('role', 'owner')->where('status', 'approved')->where('is_locked', true)->count(),
            'renewalsCount' => User::query()->where('role', 'owner')->where('renewal_pending', true)->count(),
            'totalMembers' => Member::query()->count(),
            'unusedCodes' => AdminCode::query()->where('is_used', false)->count(),
            'settings' => Setting::current(),
            'recentPending' => User::query()->where('role', 'owner')->where('status', 'pending')->latest()->limit(5)->get(),
        ]);
    }

    public function pending(): View
    {
        return view('admin.owners', [
            'title' => 'Pending Owner Approvals',
            'mode' => 'pending',
            'owners' => User::query()->where('role', 'owner')->where('status', 'pending')->latest()->get(),
        ]);
    }

    public function approved(): View
    {
        return view('admin.owners', [
            'title' => 'Active Gym Owners',
            'mode' => 'approved',
            'owners' => User::query()->where('role', 'owner')->where('status', 'approved')->where('is_locked', false)->withCount('members')->latest()->get(),
        ]);
    }

    public function locked(): View
    {
        return view('admin.owners', [
            'title' => 'Locked Gym Owners',
            'mode' => 'locked',
            'owners' => User::query()->where('role', 'owner')->where('status', 'approved')->where('is_locked', true)->withCount('members')->latest()->get(),
        ]);
    }

    public function renewals(): View
    {
        return view('admin.renewals', [
            'owners' => User::query()->where('role', 'owner')->where('renewal_pending', true)->latest('renewal_requested_at')->get(),
        ]);
    }

    public function approveOwner(Request $request, User $owner): RedirectResponse
    {
        $action = $request->input('action');
        if (! in_array($action, ['approve', 'reject'], true) || $owner->role !== 'owner') {
            return back()->with('error', 'Invalid action.');
        }

        $wasPending = $owner->status === 'pending';
        $owner->status = $action === 'approve' ? 'approved' : 'rejected';

        if ($action === 'approve') {
            $owner->activation_date = now();
            $owner->expiry_date = now()->addDays(30);
            $owner->is_locked = false;
        }
        $owner->save();

        if ($action === 'approve' && $wasPending && $owner->referred_by_owner_id) {
            User::query()->where('id', $owner->referred_by_owner_id)->increment('successful_owner_referrals');
        }

        if ($action === 'approve' && $owner->is_free_trial && $owner->applied_admin_code) {
            AdminCode::query()->where('code', $owner->applied_admin_code)->update([
                'is_used' => true,
                'used_by_user_id' => $owner->id,
            ]);
        }

        return back()->with('success', "Gym owner {$owner->gym_name} {$action}d successfully.");
    }

    public function toggleLock(Request $request, User $owner): RedirectResponse
    {
        if ($owner->role !== 'owner') {
            return back()->with('error', 'Invalid user.');
        }

        $owner->is_locked = ! $owner->is_locked;
        $owner->save();

        $state = $owner->is_locked ? 'locked' : 'unlocked';

        return back()->with('success', "{$owner->gym_name} has been {$state}.");
    }

    public function deleteOwner(User $owner): RedirectResponse
    {
        if ($owner->role !== 'owner') {
            return back()->with('error', 'Cannot delete admin user.');
        }

        $this->uploads->delete($owner->payment_proof_url);
        $this->uploads->delete($owner->identity_proof_url);
        $this->uploads->delete($owner->upi_qr_url);
        $this->uploads->delete($owner->renewal_payment_proof_url);
        $owner->delete();

        return back()->with('success', 'Owner profile deleted permanently.');
    }

    public function handleRenewal(Request $request, User $owner): RedirectResponse
    {
        $action = $request->input('action');
        if (! in_array($action, ['approve', 'reject'], true) || $owner->role !== 'owner') {
            return back()->with('error', 'Invalid action.');
        }

        if ($action === 'approve') {
            $base = ($owner->expiry_date && $owner->expiry_date->isFuture()) ? $owner->expiry_date->copy() : now();
            $owner->expiry_date = $base->addDays(30);
            $owner->is_locked = false;
            $owner->status = 'approved';
        }

        $owner->renewal_pending = false;
        $owner->renewal_payment_proof_url = null;
        $owner->renewal_requested_at = null;
        $owner->save();

        return back()->with('success', "Renewal for {$owner->gym_name} {$action}d.");
    }

    public function codes(): View
    {
        return view('admin.codes', [
            'codes' => AdminCode::query()->with('usedBy')->latest()->get(),
        ]);
    }

    public function generateCode(Request $request): RedirectResponse
    {
        $admin = $request->attributes->get('web_user');
        $code = 'TRIAL-'.strtoupper(bin2hex(random_bytes(3)));

        AdminCode::query()->create([
            'code' => $code,
            'created_by_user_id' => $admin->id,
        ]);

        return back()->with('success', "Generated trial code: {$code}");
    }

    public function settings(): View
    {
        $settings = Setting::current();

        return view('admin.settings', [
            'settings' => $settings,
            'upiPreviewLink' => $settings->buildUpiLink((int) $settings->monthly_fee),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'admin_upi_id' => 'nullable|string|max:120',
            'admin_upi_name' => 'nullable|string|max:120',
            'monthly_fee' => 'required|integer|min:0|max:100000',
            'latest_app_version' => 'nullable|string|max:40',
            'latest_apk_url' => 'nullable|url|max:500',
            'global_qr' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $settings = Setting::current();

        if ($request->hasFile('global_qr')) {
            $this->uploads->delete($settings->global_qr_url);
            $settings->global_qr_url = $this->uploads->store($request->file('global_qr'), 'settings');
        }

        $settings->admin_upi_id = trim((string) $request->input('admin_upi_id', ''));
        $settings->admin_upi_name = trim((string) $request->input('admin_upi_name', '')) ?: 'BodyMaxxing';
        $settings->monthly_fee = (int) $request->input('monthly_fee', 499);
        $settings->latest_app_version = trim((string) $request->input('latest_app_version', '1.0.0')) ?: '1.0.0';
        $settings->latest_apk_url = trim((string) $request->input('latest_apk_url', ''));
        $settings->save();

        return back()->with('success', 'Payment & platform settings updated successfully!');
    }
}
