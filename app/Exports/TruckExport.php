<?php

namespace App\Exports;

use App\Models\trucks;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TruckExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return trucks::select('truckID', 'brand', 'year', 'mvfile', 'plate', 'engine', 'chasis', 'denomination', 'piston', 'cylinderNo', 'fuletype', 'series', 'bodyType', 'ownerName', 'ownerAddress', 'cNumber', 'ORnumber', 'ORdate', 'amount', 'grossweight', 'netWeight', 'shippingWeight', 'netcapacity')->get();
    }
    public function headings(): array
    {
        return [
            'TRUCK ID',
            'BRAND',
            'YEAR',
            'MV FILE',
            'PLATE NO.',
            'ENGINE',
            'CHASIS',
            'DENOMINATION',
            'PISTON',
            'CYLINDER NO.',
            'FUEL TYPE',
            'SERIES',
            'BODY TYPE',
            'OWNER NAME',
            'OWNER ADDRESS',
            'OWNER CONTACT NO.',
            'OR NUMBER',
            'OR DATE',
            'AMOUNT',
            'GROSS WEIGHT',
            'NET WEIGHT',
            'SHIPPING WEIGHT',
            'NET CAPACITY'
        ];
    }
}
