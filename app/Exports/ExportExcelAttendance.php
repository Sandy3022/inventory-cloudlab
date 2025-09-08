<?php

namespace App\Exports;

use App\Models\Attendances;
use App\Models\converters;
use App\Models\crews;
use App\Models\dieselconsumptions;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class ExportExcelAttendance implements FromView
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

        $from = new Carbon($this->request->from);
        $to = new Carbon($this->request->to);

        if ($this->request->from == '') {
            $attendances = Attendances::fetch()->whereDate('created_at', Carbon::today())->get();

        } else {
            $attendances = Attendances::fetch()
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
        ])
        ->where('employeeID',  $this->request->employeeID != 'ALL' ? $this->request->employeeID : '!=', '')
       ->get();
        }
        


        return view('exports.attendance')->with([
            'attendances' => $attendances,


        ]);
    }
}
