<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AppSettingsController::updatewebinfo writes these columns and the Website
 * Information form posts them, but no migration ever created them, so saving
 * site settings failed with "Unknown column 'timezone'".
 */
class AddWebsiteInfoColumnsToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = [
                'timezone'     => fn () => $table->string('timezone')->nullable(),
                'install_type' => fn () => $table->string('install_type')->nullable(),
                'locations'    => fn () => $table->string('locations')->nullable(),
                'whatsapp'     => fn () => $table->string('whatsapp')->nullable(),
                'twak'         => fn () => $table->text('twak')->nullable(),
                'tido'         => fn () => $table->text('tido')->nullable(),
                'year'         => fn () => $table->string('year')->nullable(),
                'usertheme'    => fn () => $table->string('usertheme')->nullable(),
            ];

            foreach ($columns as $name => $add) {
                if (!Schema::hasColumn('settings', $name)) {
                    $add();
                }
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
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'timezone', 'install_type', 'locations',
                'whatsapp', 'twak', 'tido', 'year', 'usertheme',
            ]);
        });
    }
}
