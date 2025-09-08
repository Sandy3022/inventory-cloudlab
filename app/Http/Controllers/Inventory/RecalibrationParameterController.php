<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;

class RecalibrationParameterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $devices = crewStores::fetch()->get();
        return view('inventory.recalibration-parameter.index')->with([
            'devices' => $devices,
        ]);
    }

    public function store(Request $request)
    {
        $terms = explode(" ", $request->employeeName);
        $provinces['data'] = provinces::all();

        $this->crews = crews::fetch()
            ->whereRaw(
                "TRIM(CONCAT(fname, ' ', lname)) like '%{$request->employeeName}%'"
            )
            ->where('store',  $request->employeeStore != 'ALL' ? $request->employeeStore : '!=', '')
            ->get();


        $this->stores = crewStores::fetch()->get();
        return view('employee.employee-list.index')->with([
            'crews' => $this->crews,
            'stores' => $this->stores,
            'provinces' => $provinces,
            'employeeStore' => $request->employeeStore,
            'employeeName' => $request->employeeName,
        ]);
    }
}
