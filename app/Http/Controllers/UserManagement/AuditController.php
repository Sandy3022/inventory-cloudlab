<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Models\Audits;

class AuditController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $this->audits = Audits::all();
        return view('user-management.Audit-Trail.index')->with([
            'audits' => $this->audits,
        ]);
    }
}
