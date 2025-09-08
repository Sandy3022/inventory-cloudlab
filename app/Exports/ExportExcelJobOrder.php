<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\dieselconsumptions;
use App\Models\EmpanadaTransaction;
use App\Models\joborderRequest;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelJobOrder implements FromView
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
        $joborderRequests = joborderRequest::fetch()->where('status', 1)->get();

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);


        if ($this->request->from == '' && $this->request->to == '') {
            $joborderRequests = joborderRequest::fetch()->where('status', 1)->get();
        } else {
            $joborderRequests = joborderRequest::search($from, $to);
        }

        return view('exports.job-order')->with([
            'joborderRequests' => $joborderRequests,


        ]);
    }
}
