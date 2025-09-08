<?php

namespace App\Imports;

use App\Models\crewStores;
use App\Models\Owners;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class OwnerImport implements ToModel, WithStartRow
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
        return new Owners([

            'storeCode' => $row[0],
            'ownerCode' => $row[1],
            'fname' => $row[2],
            'mname' => $row[3],
            'lname' => $row[4],
            'gender' => $row[5],
            'civilStatus' => $row[6],
            'birthdate' => $row[7],
            'address' => $row[8],
            'province' => $row[9],
            'city' => $row[10],
            'brgy' => $row[11],
            'mobileNo' => $row[12],
            'mobileNo2' => $row[13],
            'mobile_no3' => $row[14],
            'mobile_no4' => $row[15],
            'mobile_no5' => $row[16],
            'landlineNo1' => $row[17],
            'landlineNo2' => $row[18],
            'landlineNo3' => $row[19],
            'email' => $row[20],
            'email2' => $row[21],
            'storeStatus' => $row[22],
            'dateOfClosure' => $row[23],
            'remarks' => $row[24],
            'resumed' => $row[25],
            'modeOfPayment' => $row[26],
            'deliverySchedule' => $row[27],
            'AccountNo' => $row[28],
            'registeredName' => $row[29],
            'TIN' => $row[30],
            'registeredActivities' => $row[31],
            'tax' => $row[32],
            'renewal' => $row[33],
            'status' => $row[34],
        ]);
    }
}
