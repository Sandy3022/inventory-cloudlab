<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\crews;
use App\Models\dieselconsumptions;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelEmployee implements FromView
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
        $crews = crews::fetch()->get();

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);


        if ($this->request->employeeName == '' && $this->request->employeeStore == '') {
            $crews = crews::fetch()->get();
        } else {
            $crews = crews::fetch()
                ->whereRaw(
                    "TRIM(CONCAT(fname, ' ', lname)) like '%{$this->request->employeeName}%'"
                )
                ->where('store',  $this->request->employeeStore != 'ALL' ? $this->request->employeeStore : '!=', '')->get();
        }

        return view('exports.employee')->with([
            'crews' => $crews,


        ]);
    }
}
