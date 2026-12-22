<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'day_pass_price')) {
                    $table->unsignedInteger('day_pass_price')->default(99)->after('monthly_membership_fee');
                }
                if (! Schema::hasColumn('users', 'day_pass_enabled')) {
                    $table->boolean('day_pass_enabled')->default(true)->after('day_pass_price');
                }
            });
        }

        if (Schema::hasTable('members')) {
            Schema::table('members', function (Blueprint $table) {
                if (! Schema::hasColumn('members', 'weekly_xp')) {
                    $table->unsignedInteger('weekly_xp')->default(0)->after('streak_last_check_in');
                }
                if (! Schema::hasColumn('members', 'total_xp')) {
                    $table->unsignedInteger('total_xp')->default(0)->after('weekly_xp');
                }
                if (! Schema::hasColumn('members', 'league_tier')) {
                    $table->string('league_tier', 20)->default('Bronze')->after('total_xp');
                }
                if (! Schema::hasColumn('members', 'streak_freezes')) {
                    $table->unsignedTinyInteger('streak_freezes')->default(1)->after('league_tier');
                }
                if (! Schema::hasColumn('members', 'streak_freeze_used_at')) {
                    $table->timestamp('streak_freeze_used_at')->nullable()->after('streak_freezes');
                }
                if (! Schema::hasColumn('members', 'steps_today')) {
                    $table->unsignedInteger('steps_today')->default(0)->after('streak_freeze_used_at');
                }
                if (! Schema::hasColumn('members', 'steps_date')) {
                    $table->string('steps_date', 10)->nullable()->after('steps_today');
                }
                if (! Schema::hasColumn('members', 'wearable_source')) {
                    $table->string('wearable_source', 40)->nullable()->after('steps_date');
                }
                if (! Schema::hasColumn('members', 'last_health_sync_at')) {
                    $table->timestamp('last_health_sync_at')->nullable()->after('wearable_source');
                }
            });
        }

        if (! Schema::hasTable('day_passes')) {
            Schema::create('day_passes', function (Blueprint $table) {
                $table->id();
                $table->string('pass_code', 20)->unique();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
                $table->decimal('amount_paid', 10, 2)->default(99);
                $table->decimal('platform_fee', 10, 2)->default(15);
                $table->string('payment_method', 20)->default('upi');
                $table->string('status', 20)->default('active'); // active, redeemed, expired, cancelled
                $table->string('valid_date', 10);
                $table->timestamp('redeemed_at')->nullable();
                $table->timestamps();

                $table->index(['gym_id', 'status']);
                $table->index(['member_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('challenges')) {
            Schema::create('challenges', function (Blueprint $table) {
                $table->id();
                $table->string('title', 140);
                $table->string('description', 400)->nullable();
                $table->string('city', 80)->nullable();
                $table->string('type', 24)->default('checkins'); // checkins, streak, fatloss, steps
                $table->string('prize_label', 120)->default('Verified Badge + Store Credit');
                $table->string('starts_at', 10);
                $table->string('ends_at', 10);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('challenge_entries')) {
            Schema::create('challenge_entries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->foreignId('gym_id')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedInteger('score')->default(0);
                $table->string('progress_note', 200)->nullable();
                $table->timestamps();

                $table->unique(['challenge_id', 'member_id']);
                $table->index(['challenge_id', 'score']);
            });
        }

        if (! Schema::hasTable('dropship_products')) {
            Schema::create('dropship_products', function (Blueprint $table) {
                $table->id();
                $table->string('name', 160);
                $table->string('brand', 80)->default('BodyMaxxing Labs');
                $table->string('category', 40)->default('Protein');
                $table->string('image_url', 500)->nullable();
                $table->decimal('mrp', 10, 2)->default(0);
                $table->decimal('price', 10, 2)->default(0);
                $table->decimal('owner_commission_pct', 5, 2)->default(10.00);
                $table->string('auth_batch_code', 40)->nullable();
                $table->string('description', 400)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('dropship_orders')) {
            Schema::create('dropship_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_code', 20)->unique();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->foreignId('gym_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('dropship_product_id')->nullable()->constrained('dropship_products')->nullOnDelete();
                $table->string('product_name', 160);
                $table->decimal('amount', 10, 2)->default(0);
                $table->decimal('owner_commission', 10, 2)->default(0);
                $table->string('status', 24)->default('confirmed'); // pending, confirmed, shipped, delivered, cancelled
                $table->string('shipping_address', 300)->nullable();
                $table->string('phone', 30)->nullable();
                $table->timestamps();

                $table->index(['member_id', 'created_at']);
                $table->index(['gym_id', 'status']);
            });
        }

        if (! Schema::hasTable('trainers')) {
            Schema::create('trainers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('gym_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name', 120);
                $table->string('specialty', 120)->default('Hypertrophy & Fat Loss');
                $table->string('certification', 120)->default('ACE Certified');
                $table->unsignedTinyInteger('experience_years')->default(4);
                $table->decimal('rating', 3, 1)->default(4.9);
                $table->unsignedInteger('monthly_price')->default(1999);
                $table->unsignedInteger('form_check_price')->default(199);
                $table->string('whatsapp', 24)->nullable();
                $table->string('bio', 400)->nullable();
                $table->string('avatar_emoji', 12)->default('💪');
                $table->boolean('is_verified')->default(true);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('trainer_bookings')) {
            Schema::create('trainer_bookings', function (Blueprint $table) {
                $table->id();
                $table->string('booking_code', 20)->unique();
                $table->foreignId('trainer_id')->constrained('trainers')->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('type', 20)->default('coaching'); // coaching, form_check
                $table->decimal('amount', 10, 2)->default(0);
                $table->decimal('platform_fee', 10, 2)->default(0);
                $table->string('status', 20)->default('requested'); // requested, active, completed, cancelled
                $table->string('goal_note', 300)->nullable();
                $table->string('video_url', 400)->nullable();
                $table->text('coach_feedback')->nullable();
                $table->timestamps();

                $table->index(['member_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('member_posts')) {
            Schema::create('member_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->foreignId('gym_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('caption', 280);
                $table->longText('image_data')->nullable();
                $table->unsignedInteger('streak_badge')->default(0);
                $table->string('tag', 24)->default('Transformation');
                $table->unsignedInteger('likes_count')->default(0);
                $table->timestamps();

                $table->index(['created_at']);
            });
        }

        if (! Schema::hasTable('member_post_likes')) {
            Schema::create('member_post_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained('member_posts')->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['post_id', 'member_id']);
            });
        }

        if (! Schema::hasTable('winback_logs')) {
            Schema::create('winback_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('channel', 20)->default('whatsapp');
                $table->string('kind', 24)->default('at_risk');
                $table->string('message_preview', 300)->nullable();
                $table->timestamp('sent_at')->useCurrent();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ai_coach_messages')) {
            Schema::create('ai_coach_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('role', 16)->default('user');
                $table->text('content');
                $table->timestamps();

                $table->index(['member_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'ai_coach_messages',
            'winback_logs',
            'member_post_likes',
            'member_posts',
            'trainer_bookings',
            'trainers',
            'dropship_orders',
            'dropship_products',
            'challenge_entries',
            'challenges',
            'day_passes',
        ] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
