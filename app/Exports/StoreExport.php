<?php

namespace App\Exports;

use App\stores;
use Maatwebsite\Excel\Concerns\FromCollection;

class StoreExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return stores::all();
    }
}
