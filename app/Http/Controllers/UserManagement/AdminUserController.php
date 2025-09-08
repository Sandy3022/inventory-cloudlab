<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagement\CreateRequest;
use App\Http\Requests\UserManagement\UpdateRequest;
use App\Repositories\AuditTrail;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class AdminUserController extends Controller
{
    protected $auditTrail;
    protected $users;
    protected $userProfile;

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $this->roles = Role::fetch()->get();
        $this->users = User::fetch()->where('position', '!=', 0)->get();
        return view('user-management.index')->with([
            'users' => $this->users,
            'roles' => $this->roles,
        ]);
    }

    public function store(Request $request)
    {
        $users = User::where('email', $request->email)->count();
        if ($request->password != $request->repassword) {
            return back()->with(['error' => 'Password did not much']);
        } elseif ($users > 0) {
            return back()->with(['error' => 'Duplicate Email']);
        } else {
            User::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'email' => $request->email,
                'cNumber' => $request->cNumber,
                'position' => $request->position,
                'avatar' => asset('app-assets/images/avatar/concierge.jpg'),
                'password' => bcrypt($request->password),
                'expired_at' => $request->expirationDate
            ]);

            return back()->with(['success' => 'Added Successfully']);
        }
    }
    public function update(Request $request, $id)
    {
        $this->user = User::findOrFail($id);
        $this->user->update($this->data($request));
        return back()->with(['success' => 'Successfully Updated']);
    }

    public function destroy($id)
    {
        $this->user = User::findOrFail($id);
        $this->user->delete();

        return back()->with(['success' => 'Deleted Successfully']);
    }

    protected function data($request)
    {

        return [
            'lname' => $request->lname,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'email' => $request->email,
            'cNumber' => $request->cNumber,
            'position' => $request->position,
        ];
    }
}
