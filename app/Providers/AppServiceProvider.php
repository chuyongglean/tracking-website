<?php

namespace App\Providers;

use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;
use App\Support\HomepageContent;
use Illuminate\Support\Facades\View;
use App\Models\Settings;
use App\Models\SettingsCont;
use App\Models\TermsPrivacy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage as FacadesStorage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // One instance per request, so the home page's copy and artwork are
        // read from the two tables once however many views ask for them.
        $this->app->singleton(HomepageContent::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        FacadesStorage::extend('sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter($config));
        });

        Paginator::useBootstrap();

        // Editable home page content. Nothing is queried until a view actually
        // asks for a field, so sharing it with every view costs nothing.
        View::share('hp', $this->app->make(HomepageContent::class));

        // Sharing settings with all view
        try {
            if (Schema::hasTable('settings')) {
                $settings = Settings::where('id', '1')->first();
                $terms =  TermsPrivacy::find(1);
                $moreset =  SettingsCont::find(1);

                View::share('settings', $settings);
                View::share('terms', $terms);
                View::share('moresettings', $moreset);
                View::share('mod', $settings ? $settings->modules : null);
            }
        } catch (\Throwable $e) {
            // Database not ready yet (e.g. during install/migration); skip sharing settings.
        }
    }
}