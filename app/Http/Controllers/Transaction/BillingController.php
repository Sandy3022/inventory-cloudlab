<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Billing;
use App\Models\Branches;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\Payor;
use App\Models\provinces;
use App\Models\ServiceRate;
use Illuminate\Http\Request;
use Image;

class BillingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
              $billings = Billing::get();
              $banks = Bank::get();
                    $branches = Branches::get();
         $clinics = Clinic::get();
        return view('transaction.billing.index')->with([
             'billings' => $billings,
             'banks' => $banks,
                 'clinics' => $clinics,
             'branches' => $branches,
        ]);
    }

    public function store(Request $request)
    {
            Billing::create([
                'billing_from' => $request->billing_from,
                'billing_to' => $request->billing_to,
                'bank' => $request->bank,
                'remarks' => $request->remarks,
                'clinic' => $request->clinic,
                'branch' => $request->branch,
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $Billing = Billing::findOrFail($id);
        $Billing->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $Billing = Billing::findOrFail($id);
        $Billing->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
            'billing_from' => $request->billing_from,
            'billing_to' => $request->billing_to,
            'bank' => $request->bank,
            'remarks' => $request->remarks,
            'clinic' => $request->clinic,
            'branch' => $request->branch,
        ];
    }
}
