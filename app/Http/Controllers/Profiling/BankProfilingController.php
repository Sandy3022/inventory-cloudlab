<?php

namespace App\Http\Controllers\Profiling;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Branches;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\Payor;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;

class BankProfilingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $banks = Bank::get();
        return view('profiling.bank-profiling.index')->with([
            'banks' => $banks,
        ]);
    }

    public function store(Request $request)
    {


            Bank::create([
                'bank_name' => $request->bank_name,
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
                'status' => 1
            ]);

            return back()->with(['success' => 'Added successfully']);
    }

    public function update(Request $request, $id)
    {
        $bank = Bank::findOrFail($id);
        $bank->update($this->data($request));
        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $bank = Bank::findOrFail($id);
        $bank->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {
        return [
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
        ];
    }
}
