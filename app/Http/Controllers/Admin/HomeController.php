<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Content;
use App\Models\Faq;
use App\Models\Images;
use App\Models\Settings;
use App\Models\Testimony;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Shipments are User rows carrying a tracking number; real login accounts
     * do not have one. Every dashboard figure counts shipments only.
     */
    private function shipments()
    {
        return User::whereNotNull('trackingnumber');
    }

    /**
     * Show Admin Dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'totalShipments' => $this->shipments()->count(),
            'inTransit' => $this->shipments()->whereIn('status', ['Picked by Courier', 'On The Way'])->count(),
            'delivered' => $this->shipments()->where('status', 'Delivered')->count(),
            'onHold' => $this->shipments()->where('status', 'Custom Hold')->count(),
            'shipmentsData' => $this->shipmentsPerMonth(),
            'latestShipments' => $this->shipments()->latest()->take(5)->get(),
        ]);
    }

    /**
     * Shipment counts for Jan..Dec of the current year, for the dashboard chart.
     *
     * @return array
     */
    private function shipmentsPerMonth(): array
    {
        $counts = $this->shipments()
            ->whereYear('created_at', now()->format('Y'))
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $months = [];
        for ($month = 1; $month <= 12; $month++) {
            $months[] = (int) ($counts[$month] ?? 0);
        }

        return $months;
    }

    public function aboutpage()
    {
        return view('admin.about')
            ->with(array(
                'title' => 'About',
            ));
    }

    public function frontpage()
    {
        return view('admin.Settings.FrontendSettings.frontpage', [
            'title' => 'Front page management',
            'faqs' => Faq::orderByDesc('id')->get(),
            'images' => Images::orderBy('id', 'desc')->get(),
            'testimonies' => Testimony::orderBy('id', 'desc')->get(),
            'contents' => Content::orderBy('id', 'desc')->get(),
        ]);
    }

    public function addmanager()
    {
        return view('admin.addadmin')->with(array(
            'title' => 'Add new manager',
            'settings' => Settings::where('id', '=', '1')->first()
        ));
    }

    public function madmin()
    {
        return view('admin.madmin')->with(array(
            'admins' => Admin::orderby('id', 'desc')->get(),
            'title' => 'Manage managers',
        ));
    }

    public function adminprofile()
    {
        return view('admin.Profile.profile')
            ->with(array(
                'title' => 'Admin Profile',
            ));
    }
}
