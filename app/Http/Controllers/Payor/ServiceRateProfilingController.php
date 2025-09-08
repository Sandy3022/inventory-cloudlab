<?php

namespace App\Http\Controllers\Payor;

use App\Http\Controllers\Controller;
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

class ServiceRateProfilingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $serviceRates = ServiceRate::get();
              $clinics = Clinic::get();
        return view('payor.service-rate-profiling.index')->with([
            'serviceRates' => $serviceRates,
             'clinics' => $clinics,
        ]);
    }

    public function store(Request $request)
    {


            ServiceRate::create([
                'clinic_id' => $request->clinic_id,
                'device_type' => $request->device_type,
                'cash_rate' => $request->cash_rate,
                'cash_rate_senior' => $request->cash_rate_senior,
                'hmo_rate' => $request->hmo_rate,
                'hmo_rate_senior' => $request->hmo_rate_senior,
                'others' => $request->others,
                'effectivity_date' => $request->effectivity_date,
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $ServiceRate = ServiceRate::findOrFail($id);
        $ServiceRate->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $ServiceRate = ServiceRate::findOrFail($id);
        $ServiceRate->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
            'clinic_id' => $request->clinic_id,
            'device_type' => $request->device_type,
            'cash_rate' => $request->cash_rate,
            'cash_rate_senior' => $request->cash_rate_senior,
            'hmo_rate' => $request->hmo_rate,
            'hmo_rate_senior' => $request->hmo_rate_senior,
            'others' => $request->others,
            'effectivity_date' => $request->effectivity_date,
        ];
    }
}
