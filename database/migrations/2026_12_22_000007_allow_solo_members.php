<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('members')) {
            return;
        }

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $col = DB::selectOne(
                'SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                ['members', 'gym_id']
            );

            if ($col && strtoupper((string) $col->IS_NULLABLE) !== 'YES') {
                $fk = DB::selectOne(
                    'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL LIMIT 1',
                    ['members', 'gym_id']
                );
                $fkName = ($fk && ! empty($fk->CONSTRAINT_NAME))
                    ? $fk->CONSTRAINT_NAME
                    : 'members_gym_id_foreign';

                if ($fk && ! empty($fk->CONSTRAINT_NAME) && preg_match('/^[A-Za-z0-9_]+$/', $fkName)) {
                    DB::statement("ALTER TABLE `members` DROP FOREIGN KEY `{$fkName}`");
                }

                DB::statement('ALTER TABLE `members` MODIFY `gym_id` BIGINT UNSIGNED NULL');

                $fkAfter = DB::selectOne(
                    'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL LIMIT 1',
                    ['members', 'gym_id']
                );
                if (! $fkAfter) {
                    $safeFk = preg_match('/^[A-Za-z0-9_]+$/', $fkName) ? $fkName : 'members_gym_id_foreign';
                    DB::statement("ALTER TABLE `members` ADD CONSTRAINT `{$safeFk}` FOREIGN KEY (`gym_id`) REFERENCES `users` (`id`) ON DELETE CASCADE");
                }
            }

            if (! Schema::hasColumn('members', 'email')) {
                Schema::table('members', function (Blueprint $table) {
                    $table->string('email')->nullable()->after('whatsapp_number');
                });
            }

            $hasEmailUnique = DB::selectOne(
                'SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
                ['members', 'members_email_unique']
            );
            if (! $hasEmailUnique && Schema::hasColumn('members', 'email')) {
                Schema::table('members', function (Blueprint $table) {
                    $table->unique('email', 'members_email_unique');
                });
            }

            Schema::table('members', function (Blueprint $table) {
                if (! Schema::hasColumn('members', 'password')) {
                    $table->string('password')->nullable()->after('email');
                }
                if (! Schema::hasColumn('members', 'is_solo')) {
                    $table->boolean('is_solo')->default(false)->after('password');
                }
            });

            return;
        }

        Schema::table('members', function (Blueprint $table) {
            $table->foreignId('gym_id')->nullable()->change();
            if (! Schema::hasColumn('members', 'email')) {
                $table->string('email')->nullable()->unique()->after('whatsapp_number');
            }
            if (! Schema::hasColumn('members', 'password')) {
                $table->string('password')->nullable()->after('email');
            }
            if (! Schema::hasColumn('members', 'is_solo')) {
                $table->boolean('is_solo')->default(false)->after('password');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('members')) {
            return;
        }

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'is_solo')) {
                $table->dropColumn('is_solo');
            }
            if (Schema::hasColumn('members', 'password')) {
                $table->dropColumn('password');
            }
            if (Schema::hasColumn('members', 'email')) {
                $table->dropUnique('members_email_unique');
                $table->dropColumn('email');
            }
        });
    }
};
