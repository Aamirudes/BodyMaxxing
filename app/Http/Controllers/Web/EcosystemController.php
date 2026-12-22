<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AiCoachMessage;
use App\Models\Attendance;
use App\Models\Challenge;
use App\Models\ChallengeEntry;
use App\Models\DayPass;
use App\Models\DropshipOrder;
use App\Models\DropshipProduct;
use App\Models\Member;
use App\Models\MemberPost;
use App\Models\Trainer;
use App\Models\TrainerBooking;
use App\Models\User;
use App\Models\WinbackLog;
use App\Services\AiCoachService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EcosystemController extends Controller
{
    public function __construct(private AiCoachService $coach)
    {
    }

    public static function leagueTierFor(int $xp): string
    {
        return match (true) {
            $xp >= 1500 => 'Beast',
            $xp >= 900 => 'Diamond',
            $xp >= 450 => 'Gold',
            $xp >= 180 => 'Silver',
            default => 'Bronze',
        };
    }

    public static function awardXp(Member $member, int $amount): void
    {
        if (! Schema::hasColumn('members', 'weekly_xp')) {
            return;
        }
        $member->weekly_xp = (int) $member->weekly_xp + $amount;
        $member->total_xp = (int) $member->total_xp + $amount;
        $member->league_tier = self::leagueTierFor((int) $member->total_xp);
        $member->save();
    }

    private function seedDefaultDataIfEmpty(): void
    {
        if (Schema::hasTable('challenges') && Challenge::query()->count() === 0) {
            $start = Carbon::now('Asia/Kolkata')->startOfMonth()->format('Y-m-d');
            $end = Carbon::now('Asia/Kolkata')->endOfMonth()->format('Y-m-d');
            Challenge::query()->create([
                'title' => '30-Day Consistency Cup',
                'description' => 'Check in, complete workouts & keep your streak unstoppable. Top members & gyms win badges!',
                'city' => null,
                'type' => 'checkins',
                'prize_label' => 'Verified Beast Badge + Store Credit',
                'starts_at' => $start,
                'ends_at' => $end,
                'is_active' => true,
            ]);
            Challenge::query()->create([
                'title' => '10K Steps City War',
                'description' => 'Battle across gyms to rack up the highest monthly step total using Health Sync.',
                'city' => null,
                'type' => 'steps',
                'prize_label' => 'City Champion Trophy + Free Whey Drop',
                'starts_at' => $start,
                'ends_at' => $end,
                'is_active' => true,
            ]);
        }

        if (Schema::hasTable('dropship_products') && DropshipProduct::query()->count() === 0) {
            DropshipProduct::query()->insert([
                [
                    'name' => 'BodyMaxxing Isolate Whey 1 kg',
                    'brand' => 'BodyMaxxing Labs',
                    'category' => 'Protein',
                    'image_url' => null,
                    'mrp' => 3499,
                    'price' => 2699,
                    'owner_commission_pct' => 12,
                    'auth_batch_code' => 'BM-ISO-2026A',
                    'description' => '27g pure whey isolate, zero added sugar, lab-tested batch authenticity.',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Micronized Creatine Mono 250g',
                    'brand' => 'BodyMaxxing Labs',
                    'category' => 'Creatine',
                    'image_url' => null,
                    'mrp' => 1299,
                    'price' => 899,
                    'owner_commission_pct' => 15,
                    'auth_batch_code' => 'BM-CRE-2026B',
                    'description' => 'Ultra-fine unflavoured creatine monohydrate (83 servings) for strength & volume.',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Ignite Pre-Workout 300g',
                    'brand' => 'BodyMaxxing Labs',
                    'category' => 'Pre-Workout',
                    'image_url' => null,
                    'mrp' => 1899,
                    'price' => 1399,
                    'owner_commission_pct' => 12,
                    'auth_batch_code' => 'BM-PRE-2026C',
                    'description' => 'Clean pump & focus blend with citrulline malate, beta-alanine & electrolytes.',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Schema::hasTable('trainers') && Trainer::query()->count() === 0) {
            Trainer::query()->insert([
                [
                    'gym_id' => null,
                    'name' => 'Coach Aarav Mehta',
                    'specialty' => 'Fat Loss & Recomp',
                    'certification' => 'ACE Certified PT',
                    'experience_years' => 6,
                    'rating' => 4.9,
                    'monthly_price' => 2499,
                    'form_check_price' => 199,
                    'whatsapp' => '+919900000001',
                    'bio' => 'Helped 180+ busy professionals drop 8–15 kg using Indian home-cooked meals.',
                    'avatar_emoji' => '🏋️',
                    'is_verified' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'gym_id' => null,
                    'name' => 'Coach Priya Sharma',
                    'specialty' => 'Strength, Glutes & Mobility',
                    'certification' => 'CSCS & Nutrition',
                    'experience_years' => 5,
                    'rating' => 4.9,
                    'monthly_price' => 2999,
                    'form_check_price' => 249,
                    'whatsapp' => '+919900000002',
                    'bio' => 'Biomechanics specialist focused on pain-free squats, deadlifts & athletic conditioning.',
                    'avatar_emoji' => '🔥',
                    'is_verified' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    // ------------------------------------------------------------------
    // MEMBER ECOSYSTEM BOOTSTRAP & ENDPOINTS (ALL 10 FEATURES)
    // ------------------------------------------------------------------
    public function memberEcosystem(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $this->seedDefaultDataIfEmpty();

        // #1 Weekly League + Streak Freeze
        $leagueMembers = Member::query()
            ->orderByDesc('weekly_xp')
            ->orderByDesc('streak_current')
            ->limit(15)
            ->get()
            ->map(fn (Member $m, int $i) => [
                'rank' => $i + 1,
                'name' => $m->name,
                'tier' => $m->league_tier ?: 'Bronze',
                'weeklyXp' => (int) $m->weekly_xp,
                'streak' => (int) $m->streak_current,
                'isYou' => $m->id === $member->id,
                'gymName' => $m->isSolo() ? 'Home Arena' : ($m->gym?->gym_name ?? 'Gym'),
            ])->values();

        // #2 Day Passes
        $dayPasses = Schema::hasTable('day_passes')
            ? DayPass::query()->with('gym:id,gym_name,gym_city')->where('member_id', $member->id)->latest()->limit(15)->get()->map(fn (DayPass $d) => $d->toApiArray())->values()
            : collect();

        // #4 Challenges & Gym-vs-Gym Wars
        $challenges = [];
        $gymWar = [];
        if (Schema::hasTable('challenges')) {
            $myEntries = ChallengeEntry::query()->where('member_id', $member->id)->get()->keyBy('challenge_id');
            $challenges = Challenge::query()->where('is_active', true)->withCount('entries')->latest()->get()->map(function (Challenge $c) use ($myEntries) {
                $top = ChallengeEntry::query()->with('member:id,name')->where('challenge_id', $c->id)->orderByDesc('score')->limit(5)->get()
                    ->map(fn ($e, $i) => ['rank' => $i + 1, 'name' => $e->member?->name ?? 'Athlete', 'score' => (int) $e->score])->values();
                $mine = $myEntries->get($c->id);

                return [
                    'id' => (string) $c->id,
                    'title' => $c->title,
                    'description' => $c->description,
                    'city' => $c->city ?: 'All India',
                    'type' => $c->type,
                    'prizeLabel' => $c->prize_label,
                    'endsAt' => $c->ends_at,
                    'participants' => (int) $c->entries_count,
                    'joined' => (bool) $mine,
                    'myScore' => (int) ($mine?->score ?? 0),
                    'top' => $top,
                ];
            })->values();

            // Gym vs Gym Battle standings
            $warRows = ChallengeEntry::query()
                ->selectRaw('gym_id, SUM(score) as total_score, COUNT(*) as fighters')
                ->whereNotNull('gym_id')
                ->groupBy('gym_id')
                ->orderByDesc('total_score')
                ->limit(8)
                ->get();
            $gymNames = User::query()->whereIn('id', $warRows->pluck('gym_id'))->pluck('gym_name', 'id');
            $gymWar = $warRows->map(fn ($r, $i) => [
                'rank' => $i + 1,
                'gymId' => (string) $r->gym_id,
                'gymName' => $gymNames[$r->gym_id] ?? 'Partner Gym',
                'score' => (int) $r->total_score,
                'fighters' => (int) $r->fighters,
            ])->values();
        }

        // #5 Verified Transformation Feed
        $likedIds = Schema::hasTable('member_post_likes')
            ? DB::table('member_post_likes')->where('member_id', $member->id)->pluck('post_id')->all()
            : [];
        $posts = Schema::hasTable('member_posts')
            ? MemberPost::query()->with(['member:id,name', 'gym:id,gym_name'])->latest()->limit(20)->get()->map(fn (MemberPost $p) => [
                'id' => (string) $p->id,
                'author' => $p->member?->name ?? 'Athlete',
                'gymName' => $p->gym?->gym_name ?? 'Home Arena',
                'caption' => $p->caption,
                'imageData' => $p->image_data,
                'streakBadge' => (int) $p->streak_badge,
                'tag' => $p->tag,
                'likesCount' => (int) $p->likes_count,
                'likedByMe' => in_array($p->id, $likedIds, true),
                'createdAt' => $p->created_at?->diffForHumans(),
            ])->values()
            : collect();

        // #7 Verified Central Dropship Catalog & My Orders
        $dropshipProducts = Schema::hasTable('dropship_products')
            ? DropshipProduct::query()->where('is_active', true)->latest()->get()->map(fn (DropshipProduct $p) => $p->toApiArray())->values()
            : collect();
        $dropshipOrders = Schema::hasTable('dropship_orders')
            ? DropshipOrder::query()->where('member_id', $member->id)->latest()->limit(15)->get()->map(fn (DropshipOrder $o) => [
                'orderCode' => $o->order_code,
                'productName' => $o->product_name,
                'amount' => (float) $o->amount,
                'status' => ucfirst($o->status),
                'createdAt' => $o->created_at?->format('d M Y'),
            ])->values()
            : collect();

        // #10 Verified Trainers & My Bookings
        $trainers = Schema::hasTable('trainers')
            ? Trainer::query()->with('gym:id,gym_name')->where('is_active', true)->orderByDesc('is_verified')->orderByDesc('rating')->get()->map(fn (Trainer $t) => $t->toApiArray())->values()
            : collect();
        $bookings = Schema::hasTable('trainer_bookings')
            ? TrainerBooking::query()->with('trainer:id,name,avatar_emoji')->where('member_id', $member->id)->latest()->limit(15)->get()->map(fn (TrainerBooking $b) => [
                'bookingCode' => $b->booking_code,
                'trainerName' => $b->trainer?->name ?? 'Coach',
                'type' => $b->type,
                'amount' => (float) $b->amount,
                'status' => ucfirst($b->status),
                'videoUrl' => $b->video_url,
                'coachFeedback' => $b->coach_feedback,
                'createdAt' => $b->created_at?->format('d M Y'),
            ])->values()
            : collect();

        // #3 AI Coach History
        $coachHistory = Schema::hasTable('ai_coach_messages')
            ? AiCoachMessage::query()->where('member_id', $member->id)->latest()->limit(16)->get()->reverse()->values()
                ->map(fn ($msg) => ['role' => $msg->role, 'content' => $msg->content])
            : collect();

        $todayStr = Carbon::now('Asia/Kolkata')->format('Y-m-d');
        $stepsToday = $member->steps_date === $todayStr ? (int) $member->steps_today : 0;

        return response()->json([
            'ok' => true,
            'league' => [
                'tier' => $member->league_tier ?: 'Bronze',
                'weeklyXp' => (int) $member->weekly_xp,
                'totalXp' => (int) $member->total_xp,
                'streakFreezes' => (int) $member->streak_freezes,
                'board' => $leagueMembers,
            ],
            'dayPasses' => $dayPasses,
            'challenges' => $challenges,
            'gymWar' => $gymWar,
            'feed' => $posts,
            'dropship' => [
                'products' => $dropshipProducts,
                'orders' => $dropshipOrders,
            ],
            'trainers' => $trainers,
            'trainerBookings' => $bookings,
            'coachHistory' => $coachHistory,
            'health' => [
                'stepsToday' => $stepsToday,
                'stepGoal' => 10000,
                'source' => $member->wearable_source ?: 'Manual / Sensor',
                'lastSynced' => $member->last_health_sync_at?->diffForHumans() ?? 'Not synced yet',
            ],
        ]);
    }

    // #1 Use Streak Freeze
    public function useStreakFreeze(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        if ((int) $member->streak_freezes <= 0) {
            return response()->json(['message' => 'No Streak Freezes left! Keep checking in or join a gym challenge to earn one.'], 422);
        }
        $member->streak_freezes = (int) $member->streak_freezes - 1;
        $member->streak_freeze_used_at = now();
        $member->streak_last_check_in = now();
        $member->save();

        return response()->json([
            'ok' => true,
            'streakFreezes' => (int) $member->streak_freezes,
            'message' => '❄️ Streak Freeze activated! Your streak is protected today.',
        ]);
    }

    // #2 Book Multi-Gym ₹99–₹199 Day Pass
    public function buyDayPass(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate([
            'gym_id' => 'required|integer',
            'valid_date' => 'nullable|date_format:Y-m-d',
        ]);

        $gym = User::query()
            ->where('id', $validated['gym_id'])
            ->where('role', 'owner')
            ->where('status', 'approved')
            ->where('is_locked', false)
            ->first();

        if (! $gym) {
            return response()->json(['message' => 'Partner gym not found or unavailable.'], 404);
        }

        if (! ($gym->day_pass_enabled ?? true)) {
            return response()->json(['message' => 'This gym is not accepting Day Passes right now.'], 422);
        }

        $price = max(49, (int) ($gym->day_pass_price ?? 99));
        $platformFee = round($price * 0.15, 2);
        $validDate = $validated['valid_date'] ?? Carbon::now('Asia/Kolkata')->format('Y-m-d');

        do {
            $code = 'DP-'.strtoupper(Str::random(6));
        } while (DayPass::query()->where('pass_code', $code)->exists());

        $pass = DayPass::query()->create([
            'pass_code' => $code,
            'member_id' => $member->id,
            'gym_id' => $gym->id,
            'amount_paid' => $price,
            'platform_fee' => $platformFee,
            'payment_method' => 'upi',
            'status' => 'active',
            'valid_date' => $validDate,
        ]);

        self::awardXp($member, 40);

        $upiLink = null;
        if ($gym->upi_id) {
            $upiLink = 'upi://pay?'.http_build_query([
                'pa' => $gym->upi_id,
                'pn' => $gym->gym_name,
                'am' => number_format($price, 2, '.', ''),
                'cu' => 'INR',
                'tn' => "BodyMaxxing Day Pass {$code}",
            ]);
        }

        return response()->json([
            'ok' => true,
            'pass' => $pass->fresh('gym')->toApiArray(),
            'upiLink' => $upiLink,
            'message' => "Day Pass {$code} created! Show it at {$gym->gym_name} reception.",
        ], 201);
    }

    // #3 AI Coach Chat
    public function aiCoachChat(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate(['message' => 'required|string|max:500']);
        $userMsg = trim($validated['message']);

        AiCoachMessage::query()->create(['member_id' => $member->id, 'role' => 'user', 'content' => $userMsg]);
        $reply = $this->coach->reply($member, $userMsg);
        AiCoachMessage::query()->create(['member_id' => $member->id, 'role' => 'assistant', 'content' => $reply]);

        self::awardXp($member, 5);

        return response()->json(['ok' => true, 'reply' => $reply]);
    }

    // #4 Join or Log Score in City War / Transformation Challenge
    public function joinChallenge(Request $request, Challenge $challenge): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $entry = ChallengeEntry::query()->firstOrCreate(
            ['challenge_id' => $challenge->id, 'member_id' => $member->id],
            ['gym_id' => $member->gym_id, 'score' => 0]
        );

        $increment = max(0, min(50000, (int) $request->input('add_score', 0)));
        if ($increment > 0) {
            $entry->score = (int) $entry->score + $increment;
            $entry->progress_note = trim((string) $request->input('note', '')) ?: $entry->progress_note;
            $entry->save();
            self::awardXp($member, 25);
        } elseif ($entry->wasRecentlyCreated) {
            $entry->score = $challenge->type === 'streak' ? max(1, (int) $member->streak_current) : 1;
            $entry->save();
            self::awardXp($member, 30);
        }

        return response()->json([
            'ok' => true,
            'score' => (int) $entry->score,
            'message' => $increment > 0 ? "Logged +{$increment} points! Your gym rises in City Wars 🔥" : "Joined {$challenge->title}! +30 XP earned.",
        ]);
    }

    // #5 Create Post & Like Post (Verified Transformation Feed)
    public function storePost(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate([
            'caption' => 'required|string|max:280',
            'tag' => 'nullable|string|in:Transformation,PR,Check-In,Meal',
            'image_data' => 'nullable|string|max:1200000',
        ]);

        $img = $validated['image_data'] ?? null;
        if ($img && ! str_starts_with($img, 'data:image/')) {
            $img = null;
        }

        $post = MemberPost::query()->create([
            'member_id' => $member->id,
            'gym_id' => $member->gym_id,
            'caption' => trim($validated['caption']),
            'tag' => $validated['tag'] ?? 'Transformation',
            'image_data' => $img,
            'streak_badge' => (int) $member->streak_current,
            'likes_count' => 0,
        ]);

        self::awardXp($member, 20);

        return response()->json([
            'ok' => true,
            'postId' => (string) $post->id,
            'message' => 'Shared to BodyMaxxing Feed! +20 XP 🔥',
        ], 201);
    }

    public function togglePostLike(Request $request, MemberPost $post): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $exists = DB::table('member_post_likes')->where('post_id', $post->id)->where('member_id', $member->id)->exists();

        if ($exists) {
            DB::table('member_post_likes')->where('post_id', $post->id)->where('member_id', $member->id)->delete();
            $post->likes_count = max(0, (int) $post->likes_count - 1);
            $liked = false;
        } else {
            DB::table('member_post_likes')->insert(['post_id' => $post->id, 'member_id' => $member->id, 'created_at' => now(), 'updated_at' => now()]);
            $post->likes_count = (int) $post->likes_count + 1;
            $liked = true;
        }
        $post->save();

        return response()->json(['ok' => true, 'liked' => $liked, 'likesCount' => (int) $post->likes_count]);
    }

    // #7 Order Verified Dropship Supplement (credits partner gym commission!)
    public function orderDropship(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'shipping_address' => 'required|string|max:300',
            'phone' => 'required|string|max:24',
        ]);

        $product = DropshipProduct::query()->where('id', $validated['product_id'])->where('is_active', true)->first();
        if (! $product) {
            return response()->json(['message' => 'Product not available.'], 404);
        }

        $commission = $member->gym_id ? round(((float) $product->price) * ((float) $product->owner_commission_pct / 100), 2) : 0.0;

        do {
            $code = 'BM-'.strtoupper(Str::random(6));
        } while (DropshipOrder::query()->where('order_code', $code)->exists());

        $order = DropshipOrder::query()->create([
            'order_code' => $code,
            'member_id' => $member->id,
            'gym_id' => $member->gym_id,
            'dropship_product_id' => $product->id,
            'product_name' => $product->name,
            'amount' => $product->price,
            'owner_commission' => $commission,
            'status' => 'confirmed',
            'shipping_address' => trim($validated['shipping_address']),
            'phone' => trim($validated['phone']),
        ]);

        self::awardXp($member, 35);

        return response()->json([
            'ok' => true,
            'orderCode' => $order->order_code,
            'message' => "Verified order {$order->order_code} confirmed! Authentic batch {$product->auth_batch_code}.",
        ], 201);
    }

    // #9 Wearable / Steps Sync Hub
    public function syncHealth(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate([
            'steps' => 'required|integer|min:0|max:100000',
            'source' => 'nullable|string|max:40',
        ]);

        $todayStr = Carbon::now('Asia/Kolkata')->format('Y-m-d');
        $prevSteps = $member->steps_date === $todayStr ? (int) $member->steps_today : 0;
        $member->steps_today = $validated['steps'];
        $member->steps_date = $todayStr;
        $member->wearable_source = trim((string) ($validated['source'] ?? 'Health Connect')) ?: 'Health Connect';
        $member->last_health_sync_at = now();
        $member->save();

        if ($validated['steps'] >= 10000 && $prevSteps < 10000) {
            self::awardXp($member, 50);
        }

        // Also update active steps challenge entry if joined
        $stepChallengeIds = Challenge::query()->where('is_active', true)->where('type', 'steps')->pluck('id');
        if ($stepChallengeIds->isNotEmpty()) {
            ChallengeEntry::query()
                ->whereIn('challenge_id', $stepChallengeIds)
                ->where('member_id', $member->id)
                ->update(['score' => max(0, (int) $validated['steps'])]);
        }

        return response()->json([
            'ok' => true,
            'stepsToday' => (int) $member->steps_today,
            'source' => $member->wearable_source,
            'message' => $validated['steps'] >= 10000
                ? '🔥 10K steps smashed! +50 XP bonus awarded.'
                : 'Steps synced with '.$member->wearable_source.' ✓',
        ]);
    }

    // #10 Book Trainer Coaching or Video Form-Check
    public function bookTrainer(Request $request): JsonResponse
    {
        $member = $request->attributes->get('web_member');
        $validated = $request->validate([
            'trainer_id' => 'required|integer',
            'type' => 'required|in:coaching,form_check',
            'goal_note' => 'nullable|string|max:300',
            'video_url' => 'nullable|url|max:400',
        ]);

        $trainer = Trainer::query()->where('id', $validated['trainer_id'])->where('is_active', true)->first();
        if (! $trainer) {
            return response()->json(['message' => 'Trainer not found.'], 404);
        }

        $amount = $validated['type'] === 'form_check' ? (float) $trainer->form_check_price : (float) $trainer->monthly_price;
        $fee = round($amount * 0.12, 2);

        do {
            $code = 'TR-'.strtoupper(Str::random(6));
        } while (TrainerBooking::query()->where('booking_code', $code)->exists());

        TrainerBooking::query()->create([
            'booking_code' => $code,
            'trainer_id' => $trainer->id,
            'member_id' => $member->id,
            'type' => $validated['type'],
            'amount' => $amount,
            'platform_fee' => $fee,
            'status' => 'requested',
            'goal_note' => trim((string) ($validated['goal_note'] ?? '')) ?: null,
            'video_url' => trim((string) ($validated['video_url'] ?? '')) ?: null,
        ]);

        self::awardXp($member, 25);

        return response()->json([
            'ok' => true,
            'bookingCode' => $code,
            'message' => "Booking {$code} sent to {$trainer->name}! They'll respond shortly.",
        ], 201);
    }

    // ------------------------------------------------------------------
    // OWNER GROWTH HUB (Win-Back #6, Day Pass #2, Dropship #7, Trainers #10)
    // ------------------------------------------------------------------
    public function ownerGrowth(Request $request): View
    {
        $owner = $request->attributes->get('web_user');
        $tz = config('gymbuds.timezone', 'Asia/Kolkata');
        $sevenDaysAgo = Carbon::now($tz)->subDays(7)->format('Y-m-d');

        // At-risk members: no attendance in 7+ days OR expiring within 5 days
        $allMembers = Member::query()->where('gym_id', $owner->id)->get();
        $recentCheckinIds = Attendance::query()
            ->where('gym_id', $owner->id)
            ->where('date_string', '>=', $sevenDaysAgo)
            ->pluck('member_id')
            ->unique()
            ->all();

        $atRisk = $allMembers->filter(fn (Member $m) => ! in_array($m->id, $recentCheckinIds, true))->values();
        $expiringSoon = $allMembers->filter(fn (Member $m) => $m->expiry_date && $m->expiry_date->between(now(), now()->addDays(7)))->values();

        $passes = DayPass::query()->with('member:id,name,email,whatsapp_number')->where('gym_id', $owner->id)->latest()->limit(30)->get();
        $commissionEarned = (float) DropshipOrder::query()->where('gym_id', $owner->id)->where('status', '!=', 'cancelled')->sum('owner_commission');
        $dropshipOrders = DropshipOrder::query()->with('member:id,name')->where('gym_id', $owner->id)->latest()->limit(20)->get();
        $trainers = Trainer::query()->where('gym_id', $owner->id)->latest()->get();
        $trainerIds = $trainers->pluck('id');
        $bookings = $trainerIds->isNotEmpty()
            ? TrainerBooking::query()->with(['member:id,name', 'trainer:id,name'])->whereIn('trainer_id', $trainerIds)->latest()->limit(25)->get()
            : collect();
        $winbackLogs = WinbackLog::query()->with('member:id,name')->where('gym_id', $owner->id)->latest('sent_at')->limit(15)->get();

        return view('owner.growth', [
            'owner' => $owner,
            'atRisk' => $atRisk,
            'expiringSoon' => $expiringSoon,
            'passes' => $passes,
            'commissionEarned' => $commissionEarned,
            'dropshipOrders' => $dropshipOrders,
            'trainers' => $trainers,
            'bookings' => $bookings,
            'winbackLogs' => $winbackLogs,
        ]);
    }

    public function ownerDayPassSettings(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $validated = $request->validate([
            'day_pass_price' => 'required|integer|min:49|max:2000',
            'day_pass_enabled' => 'nullable|boolean',
        ]);
        $owner->day_pass_price = (int) $validated['day_pass_price'];
        $owner->day_pass_enabled = $request->boolean('day_pass_enabled');
        $owner->save();

        return back()->with('success', 'Day Pass settings updated!');
    }

    public function ownerRedeemPass(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $code = strtoupper(trim((string) $request->input('pass_code', '')));
        $pass = DayPass::query()->where('pass_code', $code)->where('gym_id', $owner->id)->first();
        if (! $pass) {
            return back()->with('error', "Day Pass {$code} not found for your gym.");
        }
        if ($pass->status === 'redeemed') {
            return back()->with('error', "Day Pass {$code} was already redeemed.");
        }
        $pass->status = 'redeemed';
        $pass->redeemed_at = now();
        $pass->save();

        return back()->with('success', "Pass {$code} redeemed! Welcome your trial guest.");
    }

    public function ownerLogWinback(Request $request, Member $member): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($member->gym_id === $owner->id, 404);
        WinbackLog::query()->create([
            'gym_id' => $owner->id,
            'member_id' => $member->id,
            'channel' => 'whatsapp',
            'kind' => (string) $request->input('kind', 'at_risk'),
            'message_preview' => mb_substr((string) $request->input('message', ''), 0, 290),
            'sent_at' => now(),
        ]);

        return back()->with('success', "Win-back nudge logged for {$member->name}.");
    }

    public function ownerStoreTrainer(Request $request): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'specialty' => 'required|string|max:120',
            'certification' => 'nullable|string|max:120',
            'experience_years' => 'nullable|integer|min:1|max:40',
            'monthly_price' => 'required|integer|min:199|max:50000',
            'form_check_price' => 'required|integer|min:49|max:5000',
            'whatsapp' => 'nullable|string|max:24',
            'bio' => 'nullable|string|max:400',
        ]);

        Trainer::query()->create([
            ...$validated,
            'gym_id' => $owner->id,
            'certification' => $validated['certification'] ?: 'Certified Coach',
            'experience_years' => $validated['experience_years'] ?: 3,
            'avatar_emoji' => '💪',
            'is_verified' => true,
            'is_active' => true,
        ]);

        return back()->with('success', "Trainer {$validated['name']} added to marketplace!");
    }

    public function ownerReplyBooking(Request $request, TrainerBooking $booking): RedirectResponse
    {
        $owner = $request->attributes->get('web_user');
        abort_unless($booking->trainer && $booking->trainer->gym_id === $owner->id, 404);
        $booking->coach_feedback = trim((string) $request->input('coach_feedback', ''));
        $booking->status = 'completed';
        $booking->save();

        return back()->with('success', "Feedback sent for booking {$booking->booking_code}!");
    }

    // ------------------------------------------------------------------
    // ADMIN ECOSYSTEM HUB (Challenges #4, Dropship #7, Trainers #10)
    // ------------------------------------------------------------------
    public function adminEcosystem(): View
    {
        $this->seedDefaultDataIfEmpty();

        return view('admin.ecosystem', [
            'challenges' => Challenge::query()->withCount('entries')->latest()->get(),
            'dropshipProducts' => DropshipProduct::query()->latest()->get(),
            'dropshipOrders' => DropshipOrder::query()->with(['member:id,name', 'gym:id,gym_name'])->latest()->limit(30)->get(),
            'trainers' => Trainer::query()->with('gym:id,gym_name')->latest()->get(),
            'dayPassRevenue' => (float) DayPass::query()->sum('platform_fee'),
            'totalDayPasses' => DayPass::query()->count(),
        ]);
    }

    public function adminStoreChallenge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'description' => 'nullable|string|max:400',
            'city' => 'nullable|string|max:80',
            'type' => 'required|in:checkins,streak,fatloss,steps',
            'prize_label' => 'required|string|max:120',
            'ends_at' => 'required|date_format:Y-m-d',
        ]);
        Challenge::query()->create([
            ...$validated,
            'starts_at' => Carbon::now('Asia/Kolkata')->format('Y-m-d'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Challenge launched live!');
    }

    public function adminStoreDropship(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'brand' => 'required|string|max:80',
            'category' => 'required|string|max:40',
            'mrp' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'owner_commission_pct' => 'required|numeric|min:0|max:50',
            'auth_batch_code' => 'nullable|string|max:40',
            'description' => 'nullable|string|max:400',
        ]);
        DropshipProduct::query()->create([...$validated, 'is_active' => true]);

        return back()->with('success', 'Dropship product added to central store!');
    }

    public function adminStoreTrainer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'specialty' => 'required|string|max:120',
            'certification' => 'nullable|string|max:120',
            'experience_years' => 'nullable|integer|min:1|max:40',
            'monthly_price' => 'required|integer|min:199|max:50000',
            'form_check_price' => 'required|integer|min:49|max:5000',
            'whatsapp' => 'nullable|string|max:24',
            'bio' => 'nullable|string|max:400',
        ]);
        Trainer::query()->create([
            ...$validated,
            'gym_id' => null,
            'certification' => $validated['certification'] ?: 'Certified Coach',
            'experience_years' => $validated['experience_years'] ?: 3,
            'avatar_emoji' => '🏅',
            'is_verified' => true,
            'is_active' => true,
        ]);

        return back()->with('success', 'Verified trainer published!');
    }
}
