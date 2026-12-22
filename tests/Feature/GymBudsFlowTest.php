<?php

namespace Tests\Feature;

use App\Mail\PasswordResetOtpMail;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GymBudsFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::query()->create([
            'role' => 'admin',
            'owner_name' => 'Test Admin',
            'gym_name' => 'Platform',
            'mobile' => 'admin',
            'email' => 'admin@test.local',
            'password' => Hash::make('StrongPass123!'),
            'status' => 'approved',
        ]);
    }

    public function test_public_web_pages_render_ok(): void
    {
        foreach (['/', '/login', '/admin/login', '/register', '/member/login', '/forgot-password'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_full_admin_owner_member_api_lifecycle(): void
    {
        Mail::fake();
        $this->createAdmin();

        // 1. Admin logs in via JWT API
        $adminLogin = $this->postJson('/api/auth/login', [
            'identifier' => 'admin',
            'password' => 'StrongPass123!',
        ])->assertOk()->assertJsonPath('user.role', 'admin');

        $adminToken = $adminLogin->json('token');
        $adminHeaders = ['Authorization' => "Bearer {$adminToken}"];

        // 2. Admin updates UPI ID, payee name, and monthly fee
        $this->postJson('/api/admin/settings', [
            'adminUpiId' => 'myowner@okaxis',
            'adminUpiName' => 'My GymBuds',
            'monthlyFee' => 799,
            'latestAppVersion' => '2.0.0',
        ], $adminHeaders)->assertOk()->assertJsonPath('settings.monthlyFee', 799);

        $this->getJson('/api/admin/settings')
            ->assertOk()
            ->assertJsonPath('adminUpiId', 'myowner@okaxis')
            ->assertJsonPath('monthlyFee', 799);

        // 3. Admin generates free-trial code & validates it
        $codeRes = $this->postJson('/api/admin/codes', [], $adminHeaders)->assertCreated();
        $trialCode = $codeRes->json('code.code');

        $this->postJson('/api/auth/validate-admin-code', ['code' => $trialCode])
            ->assertOk()
            ->assertJsonPath('valid', true);

        // 4. Gym owner registers with trial code
        $regRes = $this->postJson('/api/auth/register', [
            'gymName' => 'Apex Barbell',
            'ownerName' => 'Aarav',
            'mobile' => '+919876543210',
            'email' => 'aarav@test.local',
            'password' => 'OwnerPass123',
            'adminCode' => $trialCode,
        ])->assertCreated();

        $ownerId = $regRes->json('userId');

        // Pending owner cannot log in yet
        $this->postJson('/api/auth/login', [
            'identifier' => '+919876543210',
            'password' => 'OwnerPass123',
        ])->assertForbidden();

        // 5. Admin approves owner -> burns trial code
        $this->postJson('/api/admin/approve', [
            'userId' => $ownerId,
            'action' => 'approve',
        ], $adminHeaders)->assertOk();

        $this->postJson('/api/auth/validate-admin-code', ['code' => $trialCode])
            ->assertOk()
            ->assertJsonPath('valid', false);

        // 6. Owner logs in and adds a member
        $ownerToken = $this->postJson('/api/auth/login', [
            'identifier' => 'aarav@test.local',
            'password' => 'OwnerPass123',
        ])->assertOk()->json('token');

        $ownerHeaders = ['Authorization' => "Bearer {$ownerToken}"];

        $memberRes = $this->postJson('/api/owner/members', [
            'name' => 'Riya',
            'whatsappNumber' => '+919111222333',
            'durationMonths' => 1,
            'feePaid' => 1500,
        ], $ownerHeaders)->assertCreated();

        $memberId = $memberRes->json('member.id');
        $memberTokenCode = $memberRes->json('member.memberToken');

        // 7. Owner adds PT sessions, deducts 1, creates/updates/deletes product
        $this->postJson('/api/owner/members/pt', [
            'memberId' => $memberId,
            'action' => 'ADD',
            'amount' => 10,
            'price' => 5000,
        ], $ownerHeaders)->assertOk()->assertJsonPath('member.ptBalance', 10);

        $this->postJson('/api/owner/members/pt', [
            'memberId' => $memberId,
            'action' => 'DEDUCT',
            'amount' => 1,
        ], $ownerHeaders)->assertOk()->assertJsonPath('member.ptBalance', 9);

        $prodId = $this->postJson('/api/owner/products', [
            'name' => 'Whey Isolate',
            'price' => 3500,
            'type' => 'ready-to-sell',
            'quantity' => 5,
        ], $ownerHeaders)->assertCreated()->json('product.id');

        $this->putJson("/api/owner/products/{$prodId}", ['quantity' => 12], $ownerHeaders)
            ->assertOk()->assertJsonPath('product.quantity', 12);

        $this->getJson('/api/owner/analytics', $ownerHeaders)
            ->assertOk()
            ->assertJsonPath('activeMembers', 1)
            ->assertJsonPath('monthlyRevenue', 6500);

        // 8. Member logs in with token, checks in, saves PR, checks leaderboard & live status
        $mJwt = $this->postJson('/api/auth/member-login', [
            'memberToken' => $memberTokenCode,
        ])->assertOk()->json('token');
        $mHeaders = ['Authorization' => "Bearer {$mJwt}"];

        $this->postJson('/api/member/checkin', [
            'gymId' => (string) $ownerId,
            'localDateString' => now()->format('Y-m-d'),
        ], $mHeaders)->assertCreated();

        // Duplicate same-day check-in returns 200
        $this->postJson('/api/member/checkin', [
            'gymId' => (string) $ownerId,
            'localDateString' => now()->format('Y-m-d'),
        ], $mHeaders)->assertOk();

        $this->postJson('/api/member/prs', [
            'exercise' => 'Bench Press',
            'weight' => 80,
        ], $mHeaders)->assertOk()->assertJsonPath('isNewRecord', true);

        $this->getJson('/api/member/leaderboard', $mHeaders)
            ->assertOk()
            ->assertJsonPath('leaderboard.0.name', 'Riya');

        $this->putJson('/api/member/settings', ['ghostMode' => true], $mHeaders)
            ->assertOk()
            ->assertJsonPath('ghostMode', true);

        $this->getJson('/api/member/live-status', $mHeaders)
            ->assertOk()
            ->assertJsonPath('activeCount', 1);

        // Tracker cloud sync via JWT API
        $this->putJson('/api/member/tracker', [
            'data' => [
                'settings' => [['id' => 'main', 'kcal' => 2400, 'protein' => 150, 'carbs' => 260, 'fat' => 70, 'water' => 3500, 'weekly' => 5]],
                'foodEntries' => [['id' => 'f1', 'date' => now()->format('Y-m-d'), 'name' => 'Paneer', 'kcal' => 296]],
            ],
        ], $mHeaders)->assertOk();

        $this->getJson('/api/member/tracker', $mHeaders)
            ->assertOk()
            ->assertJsonPath('data.settings.0.kcal', 2400);

        $this->deleteJson("/api/owner/products/{$prodId}", [], $ownerHeaders)->assertOk();

        // 9. Forgot password OTP flow
        $this->postJson('/api/auth/forgot-password/send-otp', [
            'email' => 'aarav@test.local',
        ])->assertOk();

        Mail::assertSent(PasswordResetOtpMail::class);

        $otp = User::query()->find($ownerId)->reset_otp;
        $resetToken = $this->postJson('/api/auth/forgot-password/verify-otp', [
            'email' => 'aarav@test.local',
            'otp' => $otp,
        ])->assertOk()->json('resetToken');

        $this->postJson('/api/auth/forgot-password/reset', [
            'resetToken' => $resetToken,
            'newPassword' => 'NewOwnerPass456',
        ])->assertOk();

        $this->postJson('/api/auth/login', [
            'identifier' => 'aarav@test.local',
            'password' => 'NewOwnerPass456',
        ])->assertOk();
    }

    public function test_cron_locks_expired_owners_with_secret(): void
    {
        config(['gymbuds.cron_secret' => 'top-secret-cron']);

        $expired = User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Old Gym',
            'owner_name' => 'Old Owner',
            'mobile' => '+919999888877',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'is_locked' => false,
            'expiry_date' => now()->subDays(2),
        ]);

        $this->getJson('/api/cron/lock-owners')->assertUnauthorized();

        $this->getJson('/api/cron/lock-owners', [
            'Authorization' => 'Bearer top-secret-cron',
        ])->assertOk();

        $this->assertTrue($expired->fresh()->is_locked);
    }

    public function test_web_admin_settings_and_owner_isolation(): void
    {
        $admin = $this->createAdmin();

        $this->post('/login', [
            'identifier' => 'admin',
            'password' => 'StrongPass123!',
            'is_admin' => 1,
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/settings', [
            'admin_upi_id' => 'ownerupi@okicici',
            'admin_upi_name' => 'Hashir Gym',
            'monthly_fee' => 599,
            'latest_app_version' => '1.1.0',
        ])->assertRedirect();

        $settings = Setting::current();
        $this->assertSame('ownerupi@okicici', $settings->admin_upi_id);
        $this->assertSame(599, $settings->monthly_fee);
        $this->get('/admin/settings')->assertOk()->assertSee('ownerupi@okicici');
        $this->get('/admin')->assertOk()->assertSee('BodyMaxxing');

        // Create owner + member and test unified Member PWA + web sync
        $owner = User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Cloud Gym',
            'owner_name' => 'Owner',
            'mobile' => '+918888777766',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'expiry_date' => now()->addDays(30),
        ]);
        $member = \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Kabir',
            'whatsapp_number' => '+917777666655',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'SYNC1234',
            'referral_code' => 'MEM-SYNC1234',
            'history' => [],
            'pt_history' => [],
            'prs' => [],
        ]);

        $this->post('/member/login', ['member_token' => 'SYNC1234'])
            ->assertRedirect(route('member.dashboard'));

        $this->get('/member')->assertOk()->assertSee('BodyMaxxing')->assertSee('SYNC1234');
        $this->putJson('/member/tracker/sync', ['data' => ['waterEntries' => [['id' => 'w1', 'ml' => 500]]]])
            ->assertOk()
            ->assertJsonPath('ok', true);
        $this->getJson('/member/tracker/bootstrap')
            ->assertOk()
            ->assertJsonPath('tracker.waterEntries.0.ml', 500);
        $this->postJson('/member/checkin/json', ['gym_id' => (string) $owner->id])
            ->assertOk()
            ->assertJsonPath('ok', true);
        $this->postJson('/member/prs/json', ['exercise' => 'Squat', 'weight' => 120])
            ->assertOk()
            ->assertJsonPath('isNewRecord', true);
        $this->postJson('/member/ghost-mode/json')
            ->assertOk()
            ->assertJsonPath('ghostMode', true);

        $this->assertNotNull($admin->id);
        $this->assertNotNull($member->id);
    }

    public function test_admin_manages_exercises_and_owner_only_selects_splits(): void
    {
        $admin = $this->createAdmin();
        $this->seed(\Database\Seeders\ExerciseLibrarySeeder::class);
        $this->assertSame(1324, \App\Models\Exercise::query()->count());
        $withGif = \App\Models\Exercise::query()->whereNotNull('gif_url')->whereNotNull('thumb_url')->get();
        $this->assertSame(1324, $withGif->count());
        // Spot check first 20 + last 20 files exist on disk (fast)
        foreach ($withGif->take(20)->merge($withGif->slice(-20)) as $ex) {
            $this->assertFileExists(public_path(ltrim($ex->gif_url, '/')));
            $this->assertFileExists(public_path(ltrim($ex->thumb_url, '/')));
        }

        $owner = User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Titan Gym',
            'owner_name' => 'Coach',
            'mobile' => '+919000111222',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'expiry_date' => now()->addDays(30),
        ]);
        $member = \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Dev',
            'whatsapp_number' => '+919000111333',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'DEMO1234',
            'referral_code' => 'MEM-DEMO1234',
            'history' => [],
            'pt_history' => [],
            'prs' => [],
        ]);

        // 1. Admin manages master exercise library & sets GIF for Bench press
        $this->post('/login', ['identifier' => 'admin', 'password' => 'StrongPass123!', 'is_admin' => 1])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/exercises')->assertOk()->assertSee('Exercises &amp; GIFs', false);

        $bench = \App\Models\Exercise::query()->where('name', 'Barbell Bench Press')->firstOrFail();
        $this->post("/admin/exercises/{$bench->id}", [
            'gif_url' => 'https://example.com/admin-bench.gif',
        ])->assertRedirect();

        $this->assertSame('https://example.com/admin-bench.gif', $bench->fresh()->gif_url);
        $this->post('/logout');

        // 2. Owner can ONLY select splits/workouts — cannot upload GIFs or create exercises
        $this->post('/login', ['identifier' => '+919000111222', 'password' => 'pass1234'])
            ->assertRedirect(route('owner.dashboard'));

        $this->get('/owner/workouts')
            ->assertOk()
            ->assertSee('Essential Gym Workouts')
            ->assertDontSee('Upload Your Own GIF');

        $this->post('/owner/workouts/exercises', ['name' => 'Hack'])->assertNotFound();
        $this->post("/owner/workouts/exercises/{$bench->id}/gif", ['gif_url' => 'https://evil.test/x.gif'])->assertNotFound();

        $this->post('/owner/workouts/preset', ['split_name' => 'Push Pull Legs'])
            ->assertRedirect();
        $this->assertSame(7, \App\Models\GymWorkoutPlan::query()->where('gym_id', $owner->id)->count());

        // 3. Member sees Admin's master GIF + Owner's 7-day essential split
        $this->post('/logout');
        $this->post('/member/login', ['member_token' => 'DEMO1234'])
            ->assertRedirect(route('member.dashboard'));

        $boot = $this->getJson('/member/tracker/bootstrap')->assertOk()->json();
        $this->assertSame(1324, count($boot['exerciseLibrary']));
        $this->assertCount(7, $boot['gymPlan']);
        $memberBench = collect($boot['exerciseLibrary'])->firstWhere('name', 'Barbell Bench Press');
        $this->assertSame('https://example.com/admin-bench.gif', $memberBench['gifUrl']);
        $this->assertNotNull($admin->id);
        $this->assertNotNull($member->id);
    }

    public function test_ai_food_plate_scanner_endpoint_and_rate_limit(): void
    {
        $owner = User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Macro Gym',
            'owner_name' => 'Owner',
            'mobile' => '+919555444333',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'expiry_date' => now()->addDays(30),
        ]);
        \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Ananya',
            'whatsapp_number' => '+919555444222',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'SCAN1234',
            'referral_code' => 'MEM-SCAN1234',
            'history' => [],
            'pt_history' => [],
            'prs' => [],
        ]);

        // Unauthenticated blocked
        $this->postJson('/api/scan-food', ['image' => 'abc', 'mimeType' => 'image/jpeg'])->assertUnauthorized();

        // Missing API key returns 503
        config(['gymbuds.gemini.api_key' => '']);
        $jwt = $this->postJson('/api/auth/member-login', ['memberToken' => 'SCAN1234'])->assertOk()->json('token');
        $this->postJson('/api/scan-food', ['image' => base64_encode('img'), 'mimeType' => 'image/jpeg'], [
            'Authorization' => "Bearer {$jwt}",
        ])->assertStatus(503);

        // Successful Gemini 2.5 Flash structured JSON response (followed by 429 rate-limit check)
        config(['gymbuds.gemini.api_key' => 'test-secret-key', 'gymbuds.gemini.model' => 'gemini-2.5-flash']);
        $okBody = [
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => json_encode([
                            'items' => [
                                [
                                    'name' => 'Wheat Roti',
                                    'portion_label' => '2 medium rotis',
                                    'estimated_grams' => 80,
                                    'calories' => 240,
                                    'protein_g' => 7.2,
                                    'carbs_g' => 44,
                                    'fat_g' => 3.5,
                                    'fiber_g' => 6,
                                ],
                                [
                                    'name' => 'Dal Tadka',
                                    'portion_label' => '1 katori',
                                    'estimated_grams' => 150,
                                    'calories' => 190,
                                    'protein_g' => 9.5,
                                    'carbs_g' => 22,
                                    'fat_g' => 6.8,
                                    'fiber_g' => 5.5,
                                ],
                            ],
                            'total_calories' => 430,
                            'total_protein_g' => 16.7,
                            'total_carbs_g' => 66,
                            'total_fat_g' => 10.3,
                        ]),
                    ]],
                ],
            ]],
        ];

        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::sequence()
                ->push($okBody, 200)
                ->push($okBody, 200)
                ->push(['error' => ['message' => 'Quota exceeded']], 429),
        ]);

        $res = $this->postJson('/api/scan-food', [
            'image' => base64_encode('fake-jpeg-bytes'),
            'mimeType' => 'image/jpeg',
        ], ['Authorization' => "Bearer {$jwt}"])->assertOk();

        $res->assertJsonPath('items.0.name', 'Wheat Roti')
            ->assertJsonPath('items.1.portion_label', '1 katori')
            ->assertJsonPath('total_calories', 430)
            ->assertJsonPath('total_protein_g', 16.7);

        // Verify web session route + UI markup
        $this->post('/member/login', ['member_token' => 'SCAN1234'])->assertRedirect(route('member.dashboard'));
        $this->get('/member')->assertOk()->assertSee('AI Plate Scanner')->assertSee('capture="environment"', false)->assertSee('macroDonutSvg', false);
        $this->postJson('/member/scan-food', [
            'image' => base64_encode('fake-jpeg-bytes'),
            'mimeType' => 'image/jpeg',
        ])->assertOk()->assertJsonPath('total_calories', 430)->assertJsonPath('scansRemaining', 1);

        // Verify 429 rate-limit message from Gemini
        $this->postJson('/member/scan-food', [
            'image' => base64_encode('fake-jpeg-bytes'),
            'mimeType' => 'image/jpeg',
        ])->assertStatus(429)->assertJsonFragment(['message' => 'AI scanner free API rate limit reached (429). Please wait a minute and try again.']);
    }

    public function test_welcome_register_wizard_admin_meals_scan_limit_and_member_library(): void
    {
        // 1. Welcome page: no Admin Portal link, slide switch, liquid glass bubbles, pure black dark mode
        $this->get('/')->assertOk()
            ->assertDontSee('Admin Portal')
            ->assertSee('bm-switch', false)
            ->assertSee('bm-glass-bubble', false)
            ->assertSee('#000000', false);

        // 2. Register wizard: flexible 10-digit mobile, no confirm password / referral / identity proof
        $this->get('/register')->assertOk()
            ->assertDontSee('password_confirmation', false)
            ->assertDontSee('identity_proof', false)
            ->assertDontSee('owner_referral_code', false)
            ->assertSee('toggleRegPass', false);

        // Real-time email OTP endpoints
        \Illuminate\Support\Facades\Mail::fake();
        $this->postJson('/register/send-otp', ['email' => 'wizard@gym.test'])->assertOk()->assertJsonPath('ok', true);
        $otp = session('reg_otp_code');
        $this->assertNotEmpty($otp);
        $this->postJson('/register/verify-otp', ['email' => 'wizard@gym.test', 'otp' => '000000'])->assertStatus(422);
        $this->postJson('/register/verify-otp', ['email' => 'wizard@gym.test', 'otp' => $otp])->assertOk()->assertJsonPath('verified', true);

        // Register submits cleanly without +91, confirm password, referral, or identity proof
        \Illuminate\Support\Facades\Storage::fake('local');
        $proof = \Illuminate\Http\UploadedFile::fake()->image('pay.jpg');
        $this->post('/register', [
            'gym_name' => 'Wizard Gym',
            'owner_name' => 'Aryan',
            'mobile' => '98765 43210',
            'email' => 'wizard@gym.test',
            'password' => 'secret12',
            'payment_proof' => $proof,
        ])->assertRedirect(route('login'));
        $this->assertTrue(User::query()->where('mobile', '+919876543210')->exists());

        // 3. Admin creates scheduled meal
        $admin = $this->createAdmin();
        $this->post('/login', ['identifier' => 'admin', 'password' => 'StrongPass123!', 'is_admin' => 1])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/meals')->assertOk()->assertSee('Meals &amp; Diet Library', false);
        $this->post('/admin/meals', [
            'name' => 'High Protein Dal Bowl',
            'category' => 'Lunch',
            'serving_label' => '1 bowl',
            'calories' => 380,
            'protein_g' => 22,
            'carbs_g' => 45,
            'fat_g' => 8,
            'fiber_g' => 9,
            'show_from' => '00:00',
            'show_until' => '23:59',
        ])->assertRedirect();
        $this->assertTrue(\App\Models\AdminMeal::query()->where('name', 'High Protein Dal Bowl')->exists());
        $this->post('/logout');

        // 4. Member sees curated meal, Workout Library card, Info button, no How to Perform, 3/day scan quota
        $owner = User::query()->where('mobile', '+919876543210')->firstOrFail();
        $owner->status = 'approved';
        $owner->expiry_date = now()->addDays(30);
        $owner->save();
        $member = \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Karan',
            'whatsapp_number' => '+919999888877',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'QUOTA123',
            'referral_code' => 'MEM-QUOTA',
        ]);

        $this->post('/member/login', ['member_token' => 'QUOTA123'])->assertRedirect(route('member.dashboard'));
        $this->get('/member')->assertOk()
            ->assertSee('ig-lib-fab', false)
            ->assertSee('lib-dock-card', false)
            ->assertSee('/exercise-media/gifs/0319.gif', false)
            ->assertSee('bm-mega-footer', false)
            ->assertSee('POWERED BY BODYMAXXING')
            ->assertSee('Curated Meals')
            ->assertDontSee('How to Perform');

        // 3 scans allowed, 4th blocked with midnight reset message
        $okJson = ['candidates' => [['content' => ['parts' => [['text' => json_encode(['items' => [], 'total_calories' => 100, 'total_protein_g' => 5, 'total_carbs_g' => 10, 'total_fat_g' => 3])]]]]]];
        \Illuminate\Support\Facades\Http::fake([
            'generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::sequence()
                ->push($okJson, 200)
                ->push($okJson, 200)
                ->push($okJson, 200),
        ]);
        for ($i = 1; $i <= 3; $i++) {
            $this->postJson('/member/scan-food', ['image' => base64_encode('img'), 'mimeType' => 'image/jpeg'])
                ->assertOk()
                ->assertJsonPath('scansUsed', $i)
                ->assertJsonPath('scansRemaining', 3 - $i);
        }
        $this->postJson('/member/scan-food', ['image' => base64_encode('img'), 'mimeType' => 'image/jpeg'])
            ->assertStatus(429)
            ->assertJsonFragment(['scansRemaining' => 0]);

        $this->assertNotNull($admin->id);
        $this->assertNotNull($member->id);
    }

    public function test_store_quick_view_self_pickup_checkout_and_owner_order_lifecycle(): void
    {
        $owner = User::query()->create([
            'gym_name' => 'Apex Strength',
            'owner_name' => 'Vikram',
            'mobile' => '+919876543210',
            'email' => 'vikram@apex.test',
            'password' => Hash::make('pass1234'),
            'role' => 'owner',
            'status' => 'approved',
            'is_locked' => false,
            'expiry_date' => now()->addDays(20),
            'upi_id' => 'apex@ybl',
        ]);

        $member = \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Rohan',
            'whatsapp_number' => '+919111222333',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'SHOP1234',
            'referral_code' => 'MEM-SHOP',
        ]);

        // 1. Owner sets flat online discount & adds supplement + PT package
        $this->post('/login', ['identifier' => '+919876543210', 'password' => 'pass1234'])->assertRedirect(route('owner.dashboard'));

        $this->get('/owner/payment-settings')->assertOk()->assertDontSee('online_discount_flat', false);
        $this->post('/owner/payment-settings', [
            'upi_id' => 'apex@ybl',
        ])->assertRedirect();

        $this->get('/owner/products')->assertOk()->assertSee('online_discount_flat', false);
        $this->post('/owner/products/offer', [
            'online_discount_flat' => 250,
        ])->assertRedirect();
        $this->assertEquals(250.0, $owner->fresh()->online_discount_flat);

        $this->post('/owner/products', [
            'name' => 'Gold Whey 2kg',
            'description' => '24g protein per scoop, double rich chocolate.',
            'price' => 4200,
            'type' => 'ready-to-sell',
            'quantity' => 5,
        ])->assertRedirect();

        $this->post('/owner/products', [
            'name' => '12 PT Sessions',
            'price' => 6000,
            'type' => 'pt-package',
            'pt_sessions' => 12,
        ])->assertRedirect();

        $whey = \App\Models\Product::query()->where('name', 'Gold Whey 2kg')->firstOrFail();
        $pt = \App\Models\Product::query()->where('name', '12 PT Sessions')->firstOrFail();
        $this->post('/logout');

        // 2. Member sees clean 70vh bottom sheet (no UPI QR box above cards) & places discounted online UPI order
        $this->post('/member/login', ['member_token' => 'SHOP1234'])->assertRedirect(route('member.dashboard'));
        $this->get('/member')
            ->assertOk()
            ->assertSee('id="pSheet"', false)
            ->assertSee('70vh', false)
            ->assertSee('object-fit:contain', false)
            ->assertDontSee('ps-utr', false)
            ->assertDontSee('ps-notes', false);
        $this->get('/member/products')
            ->assertOk()
            ->assertSee('id="pSheet"', false)
            ->assertSee('Gold Whey 2kg')
            ->assertDontSee('Gym UPI ID')
            ->assertDontSee('st-utr', false)
            ->assertDontSee('st-notes', false);

        $orderRes = $this->postJson('/member/orders', [
            'product_id' => $whey->id,
            'quantity' => 2,
            'unit_price' => 1, // spoofed — must be ignored
            'payment_method' => 'upi',
        ])->assertCreated();

        $orderId = $orderRes->json('order.id');
        $orderCode = $orderRes->json('order.orderCode');
        $this->assertStringStartsWith('PK-', $orderCode);
        // 2 * 4200 = 8400 minus flat ₹250 online discount = 8150
        $this->assertEquals(250.0, $orderRes->json('order.discountAmount'));
        $this->assertEquals(8150.0, $orderRes->json('order.totalAmount'));
        $this->assertStringContainsString('am=8150.00', (string) $orderRes->json('upiLink'));
        $this->assertSame('initiated', $orderRes->json('order.paymentStatus'));
        $this->assertSame(3, $whey->fresh()->quantity);

        // Cannot exceed remaining stock
        $this->postJson('/member/orders', [
            'product_id' => $whey->id,
            'quantity' => 4,
            'payment_method' => 'pay_at_gym',
        ])->assertStatus(422);

        // Place PT package order with Pay at Reception (no online discount)
        $ptRes = $this->postJson('/member/orders', [
            'product_id' => $pt->id,
            'payment_method' => 'pay_at_gym',
        ])->assertCreated();
        $ptOrderId = $ptRes->json('order.id');
        $this->assertEquals(0.0, $ptRes->json('order.discountAmount'));
        $this->assertEquals(6000.0, $ptRes->json('order.totalAmount'));

        $this->post('/logout');

        // 3. Owner manages pickup orders: cancel whey restores stock, complete PT credits sessions once
        $this->post('/login', ['identifier' => '+919876543210', 'password' => 'pass1234'])->assertRedirect(route('owner.dashboard'));
        $this->get('/owner/products?tab=orders')->assertOk()->assertSee($orderCode)->assertSee('Gold Whey 2kg');

        $this->patch("/owner/orders/{$orderId}/status", ['status' => 'ready'])->assertRedirect();
        $this->assertSame('ready', \App\Models\StoreOrder::find($orderId)->status);

        $this->patch("/owner/orders/{$orderId}/status", ['status' => 'cancelled'])->assertRedirect();
        $this->assertSame(5, $whey->fresh()->quantity);

        $this->patch("/owner/orders/{$ptOrderId}/status", ['status' => 'completed'])->assertRedirect();
        $this->assertSame(12, $member->fresh()->pt_balance);

        // Re-marking completed must NOT double-credit PT sessions
        $this->patch("/owner/orders/{$ptOrderId}/status", ['status' => 'completed'])->assertRedirect();
        $this->assertSame(12, $member->fresh()->pt_balance);
    }

    public function test_solo_home_workout_free_signup_and_arena(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $this->get('/')->assertOk()->assertSee('Start free home workout');
        $this->get('/member/login')->assertOk()->assertSee('Free / Home User')->assertSee('Create Free Home Account');
        $this->get('/member/signup')->assertOk()->assertSee('Start Home Workout')->assertSee('Send Email OTP');

        // 1. Direct signup WITHOUT OTP verification must be rejected (prevents fake accounts)
        $this->post('/member/signup', [
            'name' => 'Fake Bot',
            'email' => 'bot@fake.test',
            'password' => 'botpass123',
        ])->assertRedirect();
        $this->assertFalse(\App\Models\Member::query()->where('email', 'bot@fake.test')->exists());

        // 2. Send real-time email OTP & reject wrong OTP
        $this->postJson('/member/signup/send-otp', ['email' => 'kabir@home.test'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $sentOtp = null;
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\PasswordResetOtpMail::class, function ($mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;

            return $mail->hasTo('kabir@home.test');
        });
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $sentOtp);

        $this->postJson('/member/signup/verify-otp', [
            'email' => 'kabir@home.test',
            'otp' => '000000',
        ])->assertStatus(422);

        $this->postJson('/member/signup/verify-otp', [
            'email' => 'kabir@home.test',
            'otp' => $sentOtp,
        ])->assertOk()->assertJsonPath('verified', true);

        // 3. Verified email can complete signup
        $this->post('/member/signup', [
            'name' => 'Kabir Home',
            'email' => 'kabir@home.test',
            'password' => 'homepass12',
        ])->assertRedirect(route('member.dashboard'));

        $solo = \App\Models\Member::query()->where('email', 'kabir@home.test')->firstOrFail();
        $this->assertTrue($solo->isSolo());
        $this->assertNull($solo->gym_id);
        $this->assertTrue($solo->isActive());

        // 4. Bootstrap gives 0 AI scan limit & 7-day Home Workout default split
        $boot = $this->getJson('/member/tracker/bootstrap')->assertOk()->json();
        $this->assertSame(0, $boot['scanQuota']['limit']);
        $this->assertSame(0, $boot['scanQuota']['remaining']);
        $this->assertCount(7, $boot['gymPlan']);
        $this->assertSame('Home Workout', $boot['gymPlan'][1]['splitName']);

        // AI scanner endpoint strictly blocks solo users with 403 (0 limit)
        $this->postJson('/member/scan-food', [
            'image' => base64_encode('fake'),
            'mimeType' => 'image/jpeg',
        ])->assertStatus(403)->assertJsonPath('upgradeRequired', true)->assertJsonPath('dailyLimit', 0);

        // 5. Loads full Member Arena cleanly with Home Mode & Join Gym GPS page
        $this->get('/member')->assertOk()
            ->assertSee('Home Mode')
            ->assertSee('Home Workout Active')
            ->assertSee('Join Gym')
            ->assertSee('0 scans on Free Plan');

        // Home check-in increments streak without requiring gym QR or attendances row
        $this->postJson('/member/checkin/json', [])
            ->assertOk()
            ->assertJsonPath('context.checkedInToday', true)
            ->assertJsonPath('context.member.streakCurrent', 1);
        $this->assertSame(0, \App\Models\Attendance::query()->where('member_id', $solo->id)->count());

        // Cannot place store orders without a gym
        $this->postJson('/member/orders', [
            'product_id' => 999,
            'payment_method' => 'pay_at_gym',
        ])->assertStatus(422);

        // 6. Nearby gyms GPS API sorts approved gyms nearest-first
        User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Far Gym',
            'owner_name' => 'Far Owner',
            'mobile' => '+919111222333',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'gym_city' => 'Delhi',
            'gym_latitude' => 28.6139,
            'gym_longitude' => 77.2090,
            'monthly_membership_fee' => 1200,
            'expiry_date' => now()->addDays(30),
        ]);
        User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Near Gym',
            'owner_name' => 'Near Owner',
            'mobile' => '+919111222444',
            'password' => Hash::make('pass1234'),
            'status' => 'approved',
            'gym_address' => 'MI Road',
            'gym_city' => 'Jaipur',
            'gym_pincode' => '302001',
            'gym_latitude' => 26.9150,
            'gym_longitude' => 75.7900,
            'monthly_membership_fee' => 999,
            'expiry_date' => now()->addDays(30),
        ]);

        $nearby = $this->getJson('/member/gyms/nearby?lat=26.9124&lng=75.7873')
            ->assertOk()
            ->assertJsonPath('hasGps', true)
            ->json();
        $this->assertSame('Near Gym', $nearby['gyms'][0]['gymName']);
        $this->assertLessThan($nearby['gyms'][1]['distanceKm'], $nearby['gyms'][0]['distanceKm']);

        // Search filter by city
        $filtered = $this->getJson('/member/gyms/nearby?q=jaipur')->assertOk()->json();
        $this->assertCount(1, $filtered['gyms']);
        $this->assertSame('Near Gym', $filtered['gyms'][0]['gymName']);

        // 7. Logout & sign back in with solo email + password
        $this->post('/logout');
        $this->post('/member/login', [
            'solo_login' => 1,
            'identifier' => 'kabir@home.test',
            'password' => 'homepass12',
        ])->assertRedirect(route('member.dashboard'));

        // 8. Owner can update gym GPS location on payment settings page
        $this->post('/logout');
        $this->post('/login', ['identifier' => '+919111222444', 'password' => 'pass1234'])
            ->assertRedirect(route('owner.dashboard'));
        $this->get('/owner/payment-settings')->assertOk()->assertSee('Nearby Gym Listing');
        $this->post('/owner/payment-settings', [
            'upi_id' => 'neargym@ybl',
            'gym_address' => 'Tonk Road',
            'gym_city' => 'Jaipur',
            'gym_pincode' => '302015',
            'gym_latitude' => 26.8850,
            'gym_longitude' => 75.8050,
            'monthly_membership_fee' => 1099,
        ])->assertRedirect();
        $nearOwner = User::query()->where('mobile', '+919111222444')->firstOrFail();
        $this->assertSame('Tonk Road', $nearOwner->gym_address);
        $this->assertSame(1099, $nearOwner->monthly_membership_fee);
    }

    public function test_billion_dollar_ecosystem_all_10_features(): void
    {
        $admin = User::query()->create([
            'role' => 'admin',
            'owner_name' => 'Admin',
            'mobile' => 'admin-eco',
            'email' => 'admin-eco@test.local',
            'password' => Hash::make('StrongPass123!'),
            'status' => 'approved',
        ]);

        $owner = User::query()->create([
            'role' => 'owner',
            'gym_name' => 'Apex Iron Club',
            'owner_name' => 'Vikram',
            'mobile' => '+919888777666',
            'password' => Hash::make('ownerpass12'),
            'status' => 'approved',
            'upi_id' => 'apex@ybl',
            'day_pass_price' => 149,
            'day_pass_enabled' => true,
            'expiry_date' => now()->addDays(30),
        ]);

        $member = \App\Models\Member::query()->create([
            'gym_id' => $owner->id,
            'name' => 'Rohan',
            'whatsapp_number' => '+919777666555',
            'joining_date' => now(),
            'expiry_date' => now()->addDays(30),
            'member_token' => 'ECO12345',
            'referral_code' => 'MEM-ECO12345',
            'history' => [],
            'pt_history' => [],
            'prs' => [],
        ]);

        // 1. Member Ecosystem bootstrap auto-seeds challenges, dropship, trainers
        $this->post('/member/login', ['member_token' => 'ECO12345'])
            ->assertRedirect(route('member.dashboard'));

        $eco = $this->getJson('/member/ecosystem')->assertOk()->assertJsonPath('ok', true)->json();
        $this->assertNotEmpty($eco['challenges']);
        $this->assertNotEmpty($eco['dropship']['products']);
        $this->assertNotEmpty($eco['trainers']);

        // 2. Member Arena renders ecosystem.js cleanly
        $this->get('/member')->assertOk()->assertSee('ecosystem.js', false)->assertSee('ecoOpen', false);

        // 3. Streak Freeze (#1)
        $this->postJson('/member/league/freeze')->assertOk()->assertJsonPath('streakFreezes', 0);
        $this->postJson('/member/league/freeze')->assertStatus(422);

        // 4. Day Pass booking (#2)
        $passRes = $this->postJson('/member/day-pass', ['gym_id' => $owner->id])
            ->assertCreated()
            ->assertJsonPath('pass.amountPaid', 149)
            ->json();
        $passCode = $passRes['pass']['passCode'];
        $this->assertStringStartsWith('DP-', $passCode);

        // 5. AI Coach Chat (#3)
        config(['gymbuds.gemini.api_key' => '']);
        $this->postJson('/member/ai-coach', ['message' => 'My legs are super sore today'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // 6. City War Challenge join & progress (#4)
        $challengeId = $eco['challenges'][0]['id'];
        $this->postJson("/member/challenges/{$challengeId}/join", ['add_score' => 50])
            ->assertOk()
            ->assertJsonPath('score', 50);

        // 7. Feed Post + Like (#5)
        $postRes = $this->postJson('/member/feed', ['caption' => 'Crushed PR today!', 'tag' => 'PR'])
            ->assertCreated()
            ->json();
        $this->postJson("/member/feed/{$postRes['postId']}/like")
            ->assertOk()
            ->assertJsonPath('liked', true)
            ->assertJsonPath('likesCount', 1);

        // 8. Central Dropship Order (#7) credits partner gym commission
        $dropId = $eco['dropship']['products'][0]['id'];
        $this->postJson('/member/dropship/order', [
            'product_id' => $dropId,
            'phone' => '9777666555',
            'shipping_address' => 'MI Road Jaipur 302001',
        ])->assertCreated()->assertJsonPath('ok', true);
        $this->assertGreaterThan(0, (float) \App\Models\DropshipOrder::query()->where('gym_id', $owner->id)->sum('owner_commission'));

        // 9. Health Sync (#9) hitting 10K steps awards XP bonus
        $xpBefore = (int) $member->fresh()->total_xp;
        $this->postJson('/member/health/sync', ['steps' => 10500, 'source' => 'Health Connect'])
            ->assertOk()
            ->assertJsonPath('stepsToday', 10500);
        $this->assertGreaterThanOrEqual($xpBefore + 50, (int) $member->fresh()->total_xp);

        // 10. Verified Trainer Booking (#10)
        $trainerId = $eco['trainers'][0]['id'];
        $this->postJson('/member/trainers/book', [
            'trainer_id' => $trainerId,
            'type' => 'form_check',
            'goal_note' => 'Squat depth check',
            'video_url' => 'https://example.com/squat.mp4',
        ])->assertCreated()->assertJsonPath('ok', true);

        // 11. Owner Growth Hub (#6 Win-Back + #2 Pass Redeem + #10 Add Trainer)
        $this->post('/logout');
        $this->post('/login', ['identifier' => '+919888777666', 'password' => 'ownerpass12'])
            ->assertRedirect(route('owner.dashboard'));

        $this->get('/owner/growth')->assertOk()->assertSee('Growth Hub')->assertSee($passCode);
        $this->post('/owner/growth/redeem-pass', ['pass_code' => $passCode])->assertRedirect();
        $this->assertSame('redeemed', \App\Models\DayPass::query()->where('pass_code', $passCode)->value('status'));
        $this->post("/owner/growth/winback/{$member->id}", ['kind' => 'at_risk', 'message' => 'Miss you at gym'])->assertRedirect();
        $this->assertSame(1, \App\Models\WinbackLog::query()->where('member_id', $member->id)->count());

        // 12. Admin Ecosystem Hub
        $this->post('/logout');
        $this->post('/login', ['identifier' => 'admin-eco', 'password' => 'StrongPass123!', 'is_admin' => 1])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/ecosystem')->assertOk()->assertSee('Ecosystem Hub')->assertSee('Day-Pass Revenue');
        $this->assertNotNull($admin->id);
    }
}
