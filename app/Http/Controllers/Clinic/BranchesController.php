<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Branches;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;

class BranchesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $branches = Branches::get();
         $clinics = Clinic::get();
        return view('clinic.branches.index')->with([
            'clinics' => $clinics,
             'branches' => $branches,
        ]);
    }

    public function store(Request $request)
    {


            Branches::create([
                'branch_name' => $request->branch_name,
                'clinic_id' => $request->clinic_id,
                'address' => $request->address,
                'share' => $request->share,
                'status' => 1
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $branches = Branches::findOrFail($id);
        $branches->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $branches = Branches::findOrFail($id);
        $branches->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
            'branch_name' => $request->branch_name,
            'clinic_id' => $request->clinic_id,
            'address' => $request->address,
            'share' => $request->share,
        ];
    }
}
