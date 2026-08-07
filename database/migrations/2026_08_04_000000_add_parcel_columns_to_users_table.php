<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParcelColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'qty')) {
                $table->integer('qty')->nullable();
            }
            if (!Schema::hasColumn('users', 'cost')) {
                $table->decimal('cost', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('users', 'clearance_cost')) {
                $table->decimal('clearance_cost', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable();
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['qty', 'cost', 'clearance_cost', 'photo']);
        });
    }
}
