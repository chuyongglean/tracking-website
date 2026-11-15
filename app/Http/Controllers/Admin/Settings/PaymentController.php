<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Wdmethod;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Return view
    public function paymentview(Request $request)
    {
        $paymethod = Wdmethod::orderByDesc('id')->get();

        return view('admin.Settings.PaymentSettings.show', [
            'title' => 'Payment settings',
            'methods' => $paymethod,
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }

    public function addpaymethod(Request $request)
    {

        $this->validate($request, [
            'barcode' => 'image|mimes:jpg,jpeg,png|max:500',
        ]);

        if ($request->hasfile('barcode')) {
            $file = $request->file('barcode');
            $path = $file->store('photos', 'public');
        } else {
            $path = NULL;
        }

        $method = new Wdmethod();
        $method->name = $request['name'];
        $method->minimum = $request['minimum'];
        $method->maximum = $request['maximum'];
        $method->charges_amount = $request['charges'];
        $method->charges_type = $request['chargetype'];
        $method->duration = $request['note'];
        $method->methodtype = $request['methodtype'];
        $method->img_url = $request['url'];
        $method->bankname = $request['bank'];
        $method->account_name = $request['account_name'];
        $method->account_number = $request['account_number'];
        $method->swift_code = $request['swift'];
        $method->wallet_address = $request['walletaddress'];
        $method->barcode = $path;
        $method->network = $request['wallettype'];
        $method->type = $request['typefor'];
        $method->status = $request['status'];
        $method->save();

        return redirect()->back()->with('success', 'Payment Method Saved. vist https://roddytechgroup.com/ for more scripts');
    }

    public function editmethod($id)
    {
        // A stale or mistyped id is a 404, not a 500 from the view reading
        // properties off null.
        $paymethod = Wdmethod::findOrFail($id);

        return view('admin.Settings.PaymentSettings.editpaymethod', [
            'title' => 'Update Payment Method',
            'method' => $paymethod,
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }

    public function deletepaymethod($id)
    {
        Wdmethod::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Payment Method Deleted Successfully');
    }

    //enable or disable payment method
    public function togglePaymentMethodStatus(int $id)
    {
        $method = Wdmethod::where('id', $id)->first();

        if ($method->status == 'enabled') {
            Wdmethod::where('id', $id)->update([
                'status' => 'disabled',
            ]);
        } else {
            Wdmethod::where('id', $id)->update([
                'status' => 'enabled',
            ]);
        }
        return redirect()->back()->with('success', 'Payment Method Status Updated');
    }

    public function updatemethod(Request $request)
    {

        $this->validate($request, [
            'barcode' => 'image|mimes:jpg,jpeg,png|max:500',
        ]);

        $method =  Wdmethod::where('id', $request->id)->first();

        if ($request->hasfile('barcode')) {
            $file = $request->file('barcode');
            if (Storage::disk('public')->exists($method->barcode)) {
                Storage::disk('public')->delete($method->barcode);
            }

            $path = $file->store('photos', 'public');
        } else {
            $path = $method->barcode;
        }

        Wdmethod::where('id', $request->id)->update([
            'name' => $request['name'],
            'minimum' => $request['minimum'],
            'maximum' => $request['maximum'],
            'charges_amount' => $request['charges'],
            'charges_type' => $request['chargetype'],
            'duration' => $request['note'],
            'methodtype' => $request['methodtype'],
            'img_url' => $request['url'],
            'bankname' => $request['bank'],
            'account_name' => $request['account_name'],
            'account_number' => $request['account_number'],
            'swift_code' => $request['swift'],
            'wallet_address' => $request['walletaddress'],
            'barcode' =>  $path,
            'network' => $request['wallettype'],
            'type' => $request['typefor'],
            'status' => $request['status'],
        ]);

        return redirect()->back()->with('success', 'Payment Method Updated. vist our website at https://roddytechgroup.com/');
    }
}
