<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Shipments are stored as `users` rows carrying a `trackingnumber` (see
 * ShipmentController::listShipments). Those rows are records, not login
 * accounts, so two constraints written for real accounts blocked them:
 *
 *   - `password` was NOT NULL with no default, so every insert failed.
 *   - `email` was UNIQUE, so a second shipment to the same receiver failed.
 *
 * Account e-mail uniqueness is still enforced at the validation layer
 * (`unique:users` in CreateNewUser, UpdateUserProfileInformation, etc.).
 */
class AllowShipmentRowsInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });

        if ($this->hasIndex('users_email_unique')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_email_unique');
            });
        }

        if (!$this->hasIndex('users_email_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('email');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if ($this->hasIndex('users_email_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('users_email_index');
            });
        }

        // Only restorable while e-mails are in fact unique.
        $duplicates = DB::table('users')
            ->select('email')
            ->groupBy('email')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if (!$duplicates) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('email');
                $table->string('password')->nullable(false)->change();
            });
        }
    }

    private function hasIndex(string $name): bool
    {
        return count(DB::select("SHOW INDEX FROM `users` WHERE Key_name = ?", [$name])) > 0;
    }
}
