<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\dieselconsumptions;
use App\Models\EmpanadaTransaction;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelEmpanada implements FromView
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
        $transactions = EmpanadaTransaction::fetch()->get();

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);


        if ($this->request->from == '' && $this->request->to == '') {
            $transactions = EmpanadaTransaction::fetch()->get();
        } else {
            $transactions = EmpanadaTransaction::search($from, $to);
        }

        return view('exports.empanada')->with([
            'transactions' => $transactions,


        ]);
    }
}
