<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\pickupPoints;
use App\Models\Products;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DailySalesController extends Controller
{
    protected $auditTrail;
    protected $users;
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $this->sales = Products::fetch()->get();
        $this->salesTags = Products::fetch()->get();
        // dd($this->salesTags);
        $this->salesUntags = Products::where('productID',  Null)->get();
        return view('reports.sales.daily')->with([
            'products' => $this->sales,
            'salesTags' => $this->sales,
            'salesUntags' => $this->salesUntags,
            'from' => date('Y-m-d'),
            'to' => date('Y-m-d', strtotime("+1 days")),
            'mode_of_delivery' => '',
            'payment_method' => '',
            'pickupPoint' => '',
        ]);
    }
    public function store(Request $request)
    {
        $from = new Carbon($request->from);
        $to = new Carbon($request->to);
        $this->sales = Products::fetch()->get();
        $this->salesTags = Products::fetch()->get();
        $this->salesUntags = Products::where('productID',  Null)->get();



        return view('reports.sales.daily')->with([
            'products' => $this->sales,
            'salesTags' => $this->salesTags,
            'salesUntags' => $this->salesUntags,
            'from' => $request->from,
            'to' => $request->to,
            'mode_of_delivery' => '',
            'payment_method' => '',
            'pickupPoint' => '',
        ]);
    }
    // public function exportExcel(Request $request)
    // {

    //     return \Excel::download(new TransactionsExport($request), date('Y-m-d H:i:s') . '.csv');
    // }

    // public function importExcel(Request $request)
    // {
    //     \Excel::import(new TransactionsImport, $request->import_file);

    //     // \Session::put('success', 'Your file is imported successfully in database.');

    //     return back();
    // }
}
