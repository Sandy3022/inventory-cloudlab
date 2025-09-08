<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\dieselconsumptions;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelSoa implements FromView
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
        $converters = converters::fetch()->get();

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);


        if ($this->request->bank == '' && $this->request->from == '' && $this->request->to == '') {
            $converters = converters::fetch()->get();
        } else {
            $converters = converters::search($this->request->bank, $from, $to);
        }

        return view('exports.soa')->with([
            'converters' => $converters,


        ]);
    }
}
