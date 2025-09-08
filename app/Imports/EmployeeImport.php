<?php

namespace App\Imports;

use App\Models\converters;
use App\Models\crews;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class EmployeeImport implements ToModel, WithStartRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        $refNo = 'Ref-' . str_pad(mt_rand(0, 999999), 1, '0', STR_PAD_LEFT);
        $employees = crews::count();
        $num_padded = sprintf("%07d", 100 + $employees);
        $employeeNo = 'SH-' . $num_padded . '';
        return new crews([

            'employeeId'     => $employeeNo,
            'fname'     => $row[0] == null ? 'n/a' : $row[0],
            'mname'    => $row[1] == null ? 'n/a' : $row[1],
            'lname'     => $row[2] == null ? 'n/a' : $row[2],
            'birthday'     => $row[3] == null ? 'n/a' : $row[3],
            'department'     => $row[3] == null ? 'n/a' : $row[4],
            'position'     => $row[3] == null ? 'n/a' : $row[5],
            'store'     => $row[4] == null ? 'n/a' : $row[6],
            'email'    => $row[5] == null ? 'n/a' : $row[7],
            'cNumber'     => $row[6] == null ? 'n/a' : $row[8],
            'presentProvince'     =>0,
            'presentCity'     =>0,
            'presentBrgy'    => 0,
            'presentHouse'     =>0,
            'permanentProvince'     =>0,
            'permanentCity'     => 0,
            'permanentBrgy'    => 0,
            'permanentHouse'     =>0,
            'image'     => 'n/a',
            'refNo'    => $refNo,

        ]);
    }
}
