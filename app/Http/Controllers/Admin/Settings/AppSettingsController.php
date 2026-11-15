<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\SettingsCont;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AppSettingsController extends Controller
{
    /**
     * Drop any key that is not a real column on the table.
     *
     * Several settings columns (merchant_key, welcome_message, website_theme
     * and others) only exist on installs that ran update/setup_local.sql, and
     * are not created by any migration. Writing them blind makes the whole
     * update fail with "Unknown column", taking the settings page down on a
     * fresh install.
     */
    private function onlyRealColumns(string $table, array $data): array
    {
        $columns = Schema::getColumnListing($table);

        return array_filter(
            $data,
            fn ($key) => in_array($key, $columns, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    /**
     * Column => value pairs for the inputs this request actually carried.
     *
     * $map is column => request key. These handlers were written for a much
     * larger settings form than the one this app renders, and they used to
     * write every column regardless: one press of Save set description,
     * keywords, timezone and the rest to NULL because no input for them exists
     * on the page. A field the form did not submit is now left alone. A field
     * submitted empty still clears its column, which is what the admin asked.
     */
    private function submitted(Request $request, array $map): array
    {
        $data = [];
        foreach ($map as $column => $key) {
            if ($request->has($key)) {
                $data[$column] = $request->input($key);
            }
        }

        return $data;
    }

    // Return view
    public function appsettingshow()
    {
        $live_timezones = timezone_identifiers_list();
        include 'currencies.php';
        return view('admin.Settings.AppSettings.show', [
            'title' => 'Website information settings',
            'timezones' => $live_timezones,
            'currencies' => $currencies,
            'timezone' => config('app.timezone'),
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }
    
    public function updateTheme(Request $request){
        // `required|file`: without it, pressing the button with no file chosen
        // reached $file->extension() on null below and the admin got a 500.
        $this->validate($request, [
            'theme' => 'required|file|mimes:zip|max:30000',
        ]);
        
        $file = $request->file('theme');
        //dd($file);
        
        $settings = Settings::find(1);
        
        
        if ($file->extension() != 'zip') {
            return redirect()->back()->with('message', 'Please upload a zip file');
        }
        
        // read the content of the zip file
        $zip = new \ZipArchive();
        $open = $zip->open($file->getRealPath());

        //get theme name without the .zip extension
        $themeName = substr($file->getClientOriginalName(), 0, -4);

        if ($open === TRUE) {
            // extract the zip file to the themes folder
            $zip->extractTo(base_path("themes/{$themeName}"));
            //$zip->extractTo(public_path("themes/{$themeName}"));
            $zip->close();

            //extract the views file to the resources folder
            $zip->open(base_path("themes/{$themeName}/views.zip"));
            //$zip->open(public_path("themes/{$themeName}/views.zip"));
            $zip->extractTo(resource_path("views"));
            $zip->close();

            // add the theme to the database
            $settings->theme = $themeName;
            $settings->save();
            $this->clearCache();
            return redirect()->back()->with('success', 'Theme uploaded successfully');
        }
        
        return redirect()->back()->with('message', 'There was an error uploading the theme, please try again.');
        
    }
    
    public function clearCache()
    {
         //clear the cache with Artisan command
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
    }

    // update wensite information
    public function updatewebinfo(Request $request)
    {
        $this->validate($request, [
            'logo' => 'mimes:jpg,jpeg,png|max:500|image',
            'favicon' => 'mimes:jpg,jpeg,png,ico|max:500',
        ]);

        $settings = Settings::where('id', '=', '1')->first();

        if ($request->hasfile('logo')) {
            $file = $request->file('logo');
            Storage::disk('public')->delete($settings->logo);
            $path = $file->store('photos', 'public');
        } else {
            $path  = $settings->logo;
        }

        if ($request->hasfile('favicon')) {
            $favfile = $request->file('favicon');
            Storage::disk('public')->delete($settings->favicon);
            $pathfav = $favfile->store('photos', 'public');
        } else {
            $pathfav = $settings->favicon;
        }

        $data = $this->submitted($request, [
            'newupdate' => 'update',
            'site_name' => 'site_name',
            'description' => 'description',
            'keywords' => 'keywords',
            'timezone' => 'timezone',
            'site_title' => 'site_title',
            'install_type' => 'install_type',
            'merchant_key' => 'merchant_key',
            'tawk_to' => 'tawk_to',
            'site_address' => 'site_address',
            'welcome_message' => 'welcome_message',
            'whatsapp' => 'whatsapp',
            'twak' => 'twak',
            'tido' => 'tido',
            'year' => 'year',
            'locations' => 'locations',
            'usertheme' => 'usertheme',
        ]);
        if (array_key_exists('tawk_to', $data)) {
            $data['tawk_to'] = strip_tags((string) $data['tawk_to']);
        }
        $data['logo'] = $path;
        $data['favicon'] = $pathfav;

        Settings::where('id', '1')
            ->update($this->onlyRealColumns('settings', $data));

        // purchase_code is another setup_local.sql only column, so it is written
        // only where it actually exists.
        if (Schema::hasColumn('settings_conts', 'purchase_code') && $moreset = SettingsCont::find(1)) {
            $moreset->purchase_code = $request->purchase_code;
            $moreset->save();
        }

        return redirect()->back()->with('success', 'Settings Saved successfully. For more scripts like vist our website at https://roddytechgroup.com');
    }



    public function updatepreference(Request $request)
    {

        if ($request->return_capital == 'true') {
            $return_capital = true;
        } else {
            $return_capital = false;
        }

        $data = $this->submitted($request, [
            'contact_email' => 'contact_email',
            'currency' => 'currency',
            's_currency' => 's_currency',
            'weekend_trade' => 'weekend_trade',
            'location' => 'location',
            'trade_mode' => 'trade_mode',
            'google_translate' => 'googlet',
            'enable_kyc_registration' => 'enable_kyc_registration',
            'captcha' => 'captcha',
            'enable_with' => 'withdraw',
            'enable_social_login' => 'social',
            'enable_annoc' => 'annouc',
            'redirect_url' => 'redirect_url',
            'should_cancel_plan' => 'should_cancel_plan',
        ]);
        $data['enable_verification'] = 'yes';
        $data['enable_kyc'] = 'false';
        if ($request->has('return_capital')) {
            $data['return_capital'] = $return_capital;
        }

        Settings::where('id', 1)->update($this->onlyRealColumns('settings', $data));
        return redirect()->back()->with('success', 'Settings Saved successfully. For more scripts vist our website https://roddytechgroup.com/');
    }

    // Update email preference
    public function updateemail(Request $request)
    {
        $data = $this->onlyRealColumns('settings', $this->submitted($request, [
            'mail_server' => 'server',
            'emailfrom' => 'emailfrom',
            'emailfromname' => 'emailfromname',
            'smtp_host' => 'smtp_host',
            'smtp_port' => 'smtp_port',
            'smtp_encrypt' => 'smtp_encrypt',
            'smtp_user' => 'smtp_user',
            'smtp_password' => 'smtp_password',
            'google_id' => 'google_id',
            'google_secret' => 'google_secret',
            'google_redirect' => 'google_redirect',
            'capt_secret' => 'capt_secret',
            'capt_sitekey' => 'capt_sitekey',
        ]));

        // On a schema without the smtp_* columns nothing survives the filter,
        // and update([]) would still touch updated_at for no reason.
        if ($data) {
            Settings::where('id', '1')->update($data);
        }
            return redirect()->back()->with('success', 'Settings Saved successfully. For more scripts vist our website  https://roddytechgroup.com/');
        //return redirect()->back()->with('message', 'Action Sucessful');
    }
}
