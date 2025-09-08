<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagement\CreateRequest;
use App\Http\Requests\UserManagement\UpdateRequest;
use App\Repositories\AuditTrail;
use Illuminate\Http\Request;
use App\Members;
use App\MemberStatus;

class ManagememberController extends Controller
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
        $this->members = Members::fetch()->where('status', '>=', 1)->paginate(100);
        return view('user-management.index')->with([
            'members' => $this->members,
        ]);
    }
    public function update(UpdateRequest $request, $id)
    {
        $this->user = Members::findOrFail($id);
        $this->user->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
        ]);

        $this->memberstatus = MemberStatus::where('member_id', $id)->first();
        $this->memberstatus->update([
            'package' => $request->package,

        ]);
        $this->auditTrail->audit('user-management/admin-user', 'update');

        return back()->with(['success' => 'Updated Successfully ']);
    }

    public function destroy($id)
    {
        $this->category = Members::findOrFail($id);
        $this->category->update([
            'password' => '$2y$10$39aXZKYGqf8pqxDN11Jq7e2/ogsFcMONTgcs1QymnA8033HJKib8u',
        ]);

        return back()->with(['success' => 'Reset Successfully ']);
    }
}
