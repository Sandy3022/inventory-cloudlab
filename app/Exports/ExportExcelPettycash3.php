<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\dieselconsumptions;
use App\Models\EmpanadaTransaction;
use App\Models\pettyCash;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelPettycash3 implements FromView
{
    public function __construct($request)
    {
        $this->request = $request;


        return $this;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        // $pettycashs = pettyCash::fetch()->get();

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);


        if ($this->request->from == '' && $this->request->to == '') {
            $pettycashs = pettyCash::fetch()->get();
        } else {
            $pettycashs = pettyCash::search($from, $to);
        }

        return view('exports.pettycash3')->with([
            'pettycashs' => $pettycashs,


        ]);
    }
}
