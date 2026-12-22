<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminCode;
use App\Models\AdminMeal;
use App\Models\Exercise;
use App\Models\Member;
use App\Models\Setting;
use App\Models\User;
use App\Services\LocalUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    public function exercises(): View
    {
        $exercises = Exercise::query()
            ->whereNull('created_by_gym_id')
            ->orderBy('muscle_group')
            ->orderBy('name')
            ->get();

        $muscleGroups = $exercises->pluck('muscle_group')->merge([
            'Chest', 'Back', 'Shoulders', 'Biceps', 'Triceps', 'Legs', 'Glutes', 'Core', 'Forearms', 'Cardio & HIIT', 'Full Body & Mobility',
        ])->unique()->values();

        return view('admin.exercises', [
            'exercises' => $exercises,
            'muscleGroups' => $muscleGroups,
            'exercisesJson' => $exercises->map(fn (Exercise $e) => $e->toApiArray())->values(),
        ]);
    }

    public function storeExercise(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'muscle_group' => 'required|string|max:40',
            'secondary_muscles' => 'nullable|string|max:255',
            'equipment' => 'nullable|string|max:60',
            'difficulty' => 'required|in:Beginner,Intermediate,Advanced',
            'movement_pattern' => 'required|string|max:32',
            'tempo' => 'nullable|string|max:20',
            'gif_url' => 'nullable|url|max:500',
            'gif_file' => 'nullable|file|mimes:gif,webp,png,jpg,jpeg,mp4,webm|max:'.config('gymbuds.max_upload_kb', 5120),
            'cues_text' => 'nullable|string|max:800',
            'mistakes' => 'nullable|string|max:300',
        ]);

        $gifUrl = trim((string) $request->input('gif_url', '')) ?: null;
        if ($request->hasFile('gif_file')) {
            $gifUrl = $this->uploads->store($request->file('gif_file'), 'exercises');
        }

        $cues = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('cues_text', '')))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();

        $baseSlug = Str::slug($request->input('name'));
        $slug = Exercise::query()->where('slug', $baseSlug)->exists()
            ? $baseSlug.'-'.Str::lower(Str::random(4))
            : $baseSlug;

        Exercise::query()->create([
            'slug' => $slug,
            'name' => trim((string) $request->input('name')),
            'muscle_group' => trim((string) $request->input('muscle_group')),
            'secondary_muscles' => trim((string) $request->input('secondary_muscles', '')) ?: null,
            'equipment' => trim((string) $request->input('equipment', 'Gym')) ?: 'Gym',
            'difficulty' => $request->input('difficulty'),
            'movement_pattern' => $request->input('movement_pattern'),
            'tempo' => trim((string) $request->input('tempo', '2-1-2-0')) ?: '2-1-2-0',
            'gif_url' => $gifUrl,
            'form_cues' => $cues,
            'mistakes' => trim((string) $request->input('mistakes', '')) ?: null,
            'is_default' => true,
            'created_by_gym_id' => null,
        ]);

        return back()->with('success', 'Exercise added to master library for all gyms!');
    }

    public function updateExercise(Request $request, Exercise $exercise): RedirectResponse
    {
        abort_unless($exercise->created_by_gym_id === null, 404);

        $request->validate([
            'name' => 'nullable|string|max:120',
            'muscle_group' => 'nullable|string|max:40',
            'secondary_muscles' => 'nullable|string|max:255',
            'equipment' => 'nullable|string|max:60',
            'difficulty' => 'nullable|in:Beginner,Intermediate,Advanced',
            'movement_pattern' => 'nullable|string|max:32',
            'tempo' => 'nullable|string|max:20',
            'gif_url' => 'nullable|url|max:500',
            'gif_file' => 'nullable|file|mimes:gif,webp,png,jpg,jpeg,mp4,webm|max:'.config('gymbuds.max_upload_kb', 5120),
            'cues_text' => 'nullable|string|max:800',
            'mistakes' => 'nullable|string|max:300',
            'clear_gif' => 'nullable|boolean',
        ]);

        if ($request->filled('name')) {
            $exercise->name = trim((string) $request->input('name'));
        }
        if ($request->filled('muscle_group')) {
            $exercise->muscle_group = trim((string) $request->input('muscle_group'));
        }
        if ($request->has('secondary_muscles')) {
            $exercise->secondary_muscles = trim((string) $request->input('secondary_muscles', '')) ?: null;
        }
        if ($request->filled('equipment')) {
            $exercise->equipment = trim((string) $request->input('equipment'));
        }
        if ($request->filled('difficulty')) {
            $exercise->difficulty = $request->input('difficulty');
        }
        if ($request->filled('movement_pattern')) {
            $exercise->movement_pattern = $request->input('movement_pattern');
        }
        if ($request->has('tempo')) {
            $exercise->tempo = trim((string) $request->input('tempo', '2-1-2-0')) ?: '2-1-2-0';
        }
        if ($request->has('cues_text')) {
            $exercise->form_cues = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('cues_text', '')))
                ->map(fn ($l) => trim($l))
                ->filter()
                ->values()
                ->all();
        }
        if ($request->has('mistakes')) {
            $exercise->mistakes = trim((string) $request->input('mistakes', '')) ?: null;
        }

        if ($request->boolean('clear_gif')) {
            $this->uploads->delete($exercise->gif_url);
            $exercise->gif_url = null;
        } elseif ($request->hasFile('gif_file')) {
            $this->uploads->delete($exercise->gif_url);
            $exercise->gif_url = $this->uploads->store($request->file('gif_file'), 'exercises');
        } elseif ($request->filled('gif_url')) {
            $exercise->gif_url = trim((string) $request->input('gif_url'));
        }

        $exercise->save();

        return back()->with('success', "Updated {$exercise->name} across all gyms!");
    }

    public function deleteExercise(Exercise $exercise): RedirectResponse
    {
        abort_unless($exercise->created_by_gym_id === null, 404);
        $this->uploads->delete($exercise->gif_url);
        $exercise->delete();

        return back()->with('success', 'Exercise removed from master library.');
    }

    public function meals(): View
    {
        $nowHhmm = now()->timezone(config('gymbuds.timezone', 'Asia/Kolkata'))->format('H:i');

        return view('admin.meals', [
            'meals' => AdminMeal::query()->orderBy('category')->latest()->get(),
            'categories' => AdminMeal::CATEGORIES,
            'nowHhmm' => $nowHhmm,
        ]);
    }

    public function storeMeal(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|in:Breakfast,Lunch,Snacks,Dinner',
            'serving_label' => 'nullable|string|max:80',
            'calories' => 'required|numeric|min:0|max:10000',
            'protein_g' => 'nullable|numeric|min:0|max:500',
            'carbs_g' => 'nullable|numeric|min:0|max:1000',
            'fat_g' => 'nullable|numeric|min:0|max:500',
            'fiber_g' => 'nullable|numeric|min:0|max:200',
            'show_from' => 'required|regex:/^\d{2}:\d{2}$/',
            'show_until' => 'required|regex:/^\d{2}:\d{2}$/',
            'image_url' => 'nullable|url|max:500',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:'.config('gymbuds.max_upload_kb', 5120),
        ]);

        $imageUrl = trim((string) $request->input('image_url', '')) ?: null;
        if ($request->hasFile('image_file')) {
            $imageUrl = $this->uploads->store($request->file('image_file'), 'meals');
        }

        AdminMeal::query()->create([
            'name' => trim((string) $request->input('name')),
            'category' => $request->input('category'),
            'image_url' => $imageUrl,
            'serving_label' => trim((string) $request->input('serving_label', '1 serving')) ?: '1 serving',
            'calories' => (float) $request->input('calories'),
            'protein_g' => (float) ($request->input('protein_g') ?: 0),
            'carbs_g' => (float) ($request->input('carbs_g') ?: 0),
            'fat_g' => (float) ($request->input('fat_g') ?: 0),
            'fiber_g' => (float) ($request->input('fiber_g') ?: 0),
            'show_from' => $request->input('show_from'),
            'show_until' => $request->input('show_until'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Meal uploaded and scheduled for members!');
    }

    public function toggleMeal(AdminMeal $meal): RedirectResponse
    {
        $meal->is_active = ! $meal->is_active;
        $meal->save();

        return back()->with('success', $meal->is_active ? "{$meal->name} enabled." : "{$meal->name} hidden.");
    }

    public function deleteMeal(AdminMeal $meal): RedirectResponse
    {
        $this->uploads->delete($meal->image_url);
        $meal->delete();

        return back()->with('success', 'Meal deleted.');
    }
}
