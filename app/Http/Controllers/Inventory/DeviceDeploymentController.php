<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\Departments;
use App\Models\Designations;
use App\Models\Employees;
use App\Models\provinces;
use Illuminate\Http\Request;

class DeviceDeploymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
       $devices = crewStores::fetch()->get();
        return view('inventory.device-deployment.index')->with([
           'devices' => $devices,
        ]);
    }
}
