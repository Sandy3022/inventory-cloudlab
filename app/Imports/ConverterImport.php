<?php

namespace App\Imports;

use App\Models\converters;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ConverterImport implements ToModel, WithStartRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function startRow(): int
    {
        if (request('bank') == 'BPI') {
            return 8;
        } else {
            return 2;
        }
    }

    public function model(array $row)
    {
        if (request('bank') == 'BPI') {
            return new converters([


                'amount'     => $row[0],
                'payorName'    => $row[1],
                'clientRefNo'     => $row[4],
                'status'     => $row[5],
                'transactionDate'     => date("Y-m-d 00:00:00", strtotime($row[7])),
                'remarks'    => $row[9],
                'bank' => request('bank')

            ]);
        } else {

            $var = $row[0];
            $date = str_replace('/', '-', $var);

            $credit = $row[8] == null ? 0 : $row[8];
            $debit = $row[7] == null ? 0 : $row[7];

            $credit2 = str_replace(',', '', $credit);
            $debit2 = str_replace(',', '', $debit);
          
            $amount = $credit2 - $debit2;

            if ($row[8] != null || $row[7] != null) {
                return new converters([

                    'amount'     => $amount,
                    'payorName'    => $row[2],
                    'clientRefNo'     => $row[4],
                    'status'     => 'Successful',
                    'transactionDate'     => date("Y-m-d 00:00:00", strtotime($date)),
                    'remarks'    => $row[5],
                    'bank' => request('bank')

                ]);
            }
        }
    }
}
