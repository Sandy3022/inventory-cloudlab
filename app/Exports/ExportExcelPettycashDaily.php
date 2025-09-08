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
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class ExportExcelPettycashDaily implements FromView,  WithEvents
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
        $pettycashs = pettyCash::fetch()->whereDate('created_at', Carbon::today())->get();
        $from = new Carbon($this->request->from);


        if ($this->request->from == '') {
            $pettycashs = pettyCash::fetch()->whereDate('transactionDate', Carbon::today())->get();
        } else {
            $pettycashs  = pettyCash::daily($from, $this->request->type);
        }
        return view('exports.pettycash-daily')->with([
            'pettycashs' => $pettycashs, 'from' => $from, 'type' => $this->request->type,


        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {

                $event->sheet->getDelegate()->getStyle('A1:C1')
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('DD4B39');
            },
        ];
    }
}
