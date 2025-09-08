<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;

class ClinicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $clinics = Clinic::get();
        return view('clinic.clinics.index')->with([
            'clinics' => $clinics,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
                'name' => 'required',
                'address' => 'required',
                'cNumber' => 'required',
                'email' => 'required',
                'designation' => 'required',
            ]);

            Clinic::create([
                'name' => $request->name,
                'address' => $request->address,
                'cNumber' => $request->cNumber,
                'email' => $request->email,
                'designation' => $request->designation,
                'status' => 1
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $clinic = Clinic::findOrFail($id);
        $clinic->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $clinic = Clinic::findOrFail($id);
        $clinic->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
            'name' => $request->name,
            'address' => $request->address,
            'cNumber' => $request->cNumber,
            'email' => $request->email,
            'designation' => $request->designation,
        ];
    }
}
