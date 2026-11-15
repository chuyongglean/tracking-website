<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Faq;
use App\Models\TermsPrivacy;
use App\Models\Tp_Transaction;
use App\Models\Testimony;
use App\Mail\NewNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HomePageController extends Controller
{
    /**
     * Site settings row. Every public page renders the header/footer from it.
     */
    private function settings()
    {
        return Settings::where('id', '=', '1')->first();
    }

    public function index(){
        $settings = $this->settings();

        // Demo consignment behind the home page's transportation section, seeded
        // by Database\Seeders\SampleShipmentSeeder. Read by tracking number
        // rather than by id so it survives a reseed.
        //
        // Both may legitimately be null or empty: the seeder is optional, the
        // deploy script does not run it, and an admin may delete the shipment.
        // The section then shows a generic journey with no tracking number
        // rather than an empty card.
        $sampleShipment = User::where('trackingnumber', 'LO-SAMPLE-88729534')->first();

        // Oldest first: the section numbers these 1..n and reveals them top down,
        // so the reader follows the journey in the order it happened.
        $sampleLegs = $sampleShipment
            ? Tp_Transaction::where('user', $sampleShipment->id)->orderBy('created_at')->orderBy('id')->get()
            : collect();

        // Managed in the admin panel. May be empty on a fresh install, in which
        // case the testimonial section renders nothing rather than an empty card.
        $testimonials = Testimony::orderBy('created_at')->orderBy('id')->get();

        return view('home.index')->with(array(
            'settings' => $settings,
            'faqs'=> Faq::orderby('id', 'desc')->get(),
            'title' => $settings->site_title,
            'sampleShipment' => $sampleShipment,
            'sampleLegs' => $sampleLegs,
            'testimonials' => $testimonials,
        ));
    }

    //Terms of service route
    public function terms(){

        return view('home.terms')
        ->with(array(
            'title' => 'Terms of Service',
            'settings' => $this->settings(),
        ));
    }

    public function track(){

        return view('home.track-order')
        ->with(array(
            'title' => 'Track Your Order',
            'settings' => $this->settings(),
        ));
    }

    public function quote_request(){

        return view('home.request-quote')
        ->with(array(
            'title' => 'Request A Quote',
            'settings' => $this->settings(),
        ));
    }

    public function services(){

        return view('home.services')
        ->with(array(
            'title' => 'Our Services',
            'settings' => $this->settings(),
        ));
    }

    public function printnow($trackingnumber){

        $user = User::where('trackingnumber', $trackingnumber)->firstOrFail();

        return view('home.printinvoice', [
            'title' => 'Print Invoice',
            'user' => $user,
            'settings' => $this->settings(),
        ]);
    }

    public function trackingresult(Request $request){

        $trackingnumber = trim($request->trackingnumber);
        $courier =  User::where('trackingnumber', $trackingnumber)->first();

        if (empty($courier->trackingnumber)) {
            return redirect()->back()->with('error','Error!! Tracking number does not exist');
        }

        return view('home.track-result')
        ->with(array(
            'tracks'=> Tp_Transaction::where('user',$courier->id)->orderByDesc('id')->get(),
            'title' => 'Tracking Result',
            'courier' =>  $courier,
            'settings' => $this->settings(),
        ));
    }

    //Privacy policy route
    public function privacy(){
        $terms = TermsPrivacy::find(1);

        if ($terms && $terms->useterms == 'no') {
            return redirect()->back();
        }

        return view('home.privacy')
        ->with(array(
            'title' => 'Privacy Policy',
            // The admin-written policy; the view falls back to its built-in
            // text while this still holds the seed placeholder.
            'terms' => $terms,
            'settings' => $this->settings(),
        ));
    }

    //FAQ route
    public function faq(){

        return view('home.faq')
        ->with(array(
            'title' => 'FAQs',
            // Oldest first, so the list reads in the order questions were added
            // rather than newest at the top.
            'faqs'=> Faq::orderby('id', 'asc')->get(),
            'settings' => $this->settings(),
        ));
    }

    //about route
    public function about(){

        return view('home.about')
        ->with(array(
            'title' => 'About',
            'settings' => $this->settings(),
        ));
    }

    //Contact route
    public function contact(){
        return view('home.contact')
        ->with(array(
            'title' => 'Contact',
            'settings' => $this->settings(),
        ));
    }

    //send a quote request to the admin email
    public function sendquote(Request $request){

        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'email'                  => 'required|email|max:255',
            'phone'                  => 'nullable|string|max:40',
            'freight_type'           => 'required|string|max:60',
            'departure_country'      => 'required|string|max:255',
            'recipient_country'      => 'required|string|max:255',
            'weight'                 => 'required|string|max:60',
            'expected_delivery_date' => 'nullable|date',
            'details'                => 'nullable|string|max:2000',
        ]);

        $settings = $this->settings();

        $body = '<p>A new quote request has come in.</p><ul>'
            . '<li><strong>Name:</strong> ' . e($data['name']) . '</li>'
            . '<li><strong>Email:</strong> ' . e($data['email']) . '</li>'
            . '<li><strong>Phone:</strong> ' . e($data['phone'] ?? 'not given') . '</li>'
            . '<li><strong>Freight type:</strong> ' . e($data['freight_type']) . '</li>'
            . '<li><strong>From:</strong> ' . e($data['departure_country']) . '</li>'
            . '<li><strong>To:</strong> ' . e($data['recipient_country']) . '</li>'
            . '<li><strong>Weight:</strong> ' . e($data['weight']) . '</li>'
            . '<li><strong>Wanted by:</strong> ' . e($data['expected_delivery_date'] ?? 'not given') . '</li>'
            . '</ul><p><strong>Details:</strong><br>' . nl2br(e($data['details'] ?? '')) . '</p>';

        $subject = 'Quote request from ' . $data['name'];

        try {
            Mail::to($settings->contact_email)->send(new NewNotification($body, $subject, 'Admin'));
        } catch (\Throwable $e) {
            Log::error('Quote request mail failed: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'We could not send your request right now. Please try again or email us directly.');
        }

        return redirect()->back()
            ->with('success', 'Thanks, your quote request is in. We will get back to you shortly.');
    }

    //send contact message to admin email
    public function sendcontact(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $settings = $this->settings();

        $body = "$request->message";
        $subject = "Inquiry from $request->name with email $request->email";

        try {
            Mail::to($settings->contact_email)->send(new NewNotification($body, $subject, 'Admin'));
        } catch (\Throwable $e) {
            Log::error('Contact enquiry mail failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Your message could not be sent right now. Please try again later.');
        }

        return redirect()->back()
            ->with('success', ' Your message was sent successfully!');
    }
}
