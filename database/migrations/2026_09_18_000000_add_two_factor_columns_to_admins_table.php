<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTwoFactorColumnsToAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * The admin login, the TwoFactorVerify middleware and the admin profile
     * form all use four two-factor columns that no migration ever created on
     * `admins`. Reading a missing column is a quiet null, but the profile form
     * writes `enable_2fa`, so saving My Profile died with SQLSTATE[42S22] and
     * a 500 for every admin. Add the columns the code already expects.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('admins')) {
            return;
        }

        Schema::table('admins', function (Blueprint $table) {
            if (! Schema::hasColumn('admins', 'enable_2fa')) {
                $table->string('enable_2fa')->default('disabled');
            }
            if (! Schema::hasColumn('admins', 'token_2fa')) {
                $table->string('token_2fa')->nullable();
            }
            if (! Schema::hasColumn('admins', 'token_2fa_expiry')) {
                $table->timestamp('token_2fa_expiry')->nullable();
            }
            if (! Schema::hasColumn('admins', 'pass_2fa')) {
                $table->string('pass_2fa')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('admins')) {
            return;
        }

        Schema::table('admins', function (Blueprint $table) {
            foreach (['enable_2fa', 'token_2fa', 'token_2fa_expiry', 'pass_2fa'] as $column) {
                if (Schema::hasColumn('admins', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
