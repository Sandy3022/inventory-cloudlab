<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagement\CreateRequest;
use App\Http\Requests\UserManagement\UpdateRequest;
use App\Repositories\AuditTrail;
use Illuminate\Http\Request;
use App\Members;

class MemberController extends Controller
{
    protected $auditTrail;
    protected $users;
    public function __construct(AuditTrail $auditTrail)
    {
        $this->middleware('auth');
        $this->auditTrail = $auditTrail;
    }
    public function index()
    {
        $this->members = Members::fetch()->where('status', 1)->get();
        return view('user-management.view-members.index')->with([
            'members' => $this->members,
        ]);
    }
}
