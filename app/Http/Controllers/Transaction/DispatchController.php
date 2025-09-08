<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Branches;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\Dispatch;
use App\Models\otpCrews;
use App\Models\Payor;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;

class DispatchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $dispatch = Dispatch::get();
        return view('transaction.dispatch.index')->with([
            'dispatch' => $dispatch,
        ]);
    }

    public function store(Request $request)
    {


            Payor::create([
                'type' => $request->type,
                'payor' => $request->payor,
                'status' => 1
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $payor = Payor::findOrFail($id);
        $payor->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $payor = Payor::findOrFail($id);
        $payor->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
               'type' => $request->type,
                'payor' => $request->payor,
        ];
    }
}
