<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * The codebase this site grew out of shipped an investment/trading platform.
 * Those features are gone; this drops the tables they owned so an existing
 * install ends up with the same schema as a fresh one.
 *
 * Nothing here is referenced by the shipment tracking code. Kept tables:
 * users (shipments), tp__transactions (tracking timeline), deposits and
 * wdmethods (clearance fees), plus settings/content/admin tables.
 */
class DropLegacyInvestmentTables extends Migration
{
    /**
     * Tables belonging to removed features.
     */
    private $legacyTables = [
        'activities',
        'agents',
        'assets',
        'autologin_tokens',
        'bnc_transactions',
        'courir_trackings',
        'cp_transactions',
        'crypto_accounts',
        'crypto_records',
        'ipaddresses',
        'kycs',
        'mt4_details',
        'notifications',
        'paystacks',
        'plans',
        'upgrades',
        'user_plans',
        'userlogs',
        'withdrawals',
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->legacyTables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * These tables belonged to features that no longer exist in the codebase,
     * so there is nothing meaningful to restore.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
