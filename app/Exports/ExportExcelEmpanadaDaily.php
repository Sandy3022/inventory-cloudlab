<?php

namespace App\Exports;

use App\Models\converters;
use App\Models\dieselconsumptions;
use App\Models\EmpanadaTransaction;
use Illuminate\Contracts\View\View;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class ExportExcelEmpanadaDaily implements FromView,  WithEvents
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
        $transactions = EmpanadaTransaction::fetch()->whereDate('transactionDate', Carbon::today())->get();

        $from = new Carbon($this->request->from);


        if ($this->request->from == '') {
            $transactions = EmpanadaTransaction::fetch()->whereDate('transactionDate', Carbon::today())->get();
        } else {
            $transactions = EmpanadaTransaction::daily($from);
        }
        return view('exports.empanada-daily')->with([
            'transactions' => $transactions, 'from' => $from,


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
