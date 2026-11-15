<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenTrackingCommentOnTpTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Admins write a full paragraph into the comment on a tracking update, so
     * varchar(255) overflows and the insert dies with SQLSTATE[22001]. That
     * happens after the shipment row is already saved, so the status sticks
     * but the admin gets a 500. Widen it to TEXT, like `address` beside it.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('tp__transactions')) {
            return;
        }

        DB::statement('ALTER TABLE `tp__transactions` MODIFY `comment` TEXT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('tp__transactions')) {
            return;
        }

        DB::statement('ALTER TABLE `tp__transactions` MODIFY `comment` VARCHAR(255) NULL');
    }
}
