<?php

namespace App\Http\Controllers\Profiling;

use App\Http\Controllers\Controller;
use App\Models\Branches;
use App\Models\Clinic;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\Payor;
use App\Models\provinces;
use App\Models\ServiceRate;
use App\Models\User;
use Illuminate\Http\Request;
use Image;

class UserProfilingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         $users = User::get();
         $branches = Branches::get();
         $clinics = Clinic::get();
        return view('profiling.user-profiling.index')->with([
            'users' => $users,
            'clinics' => $clinics,
            'branches' => $branches,
        ]);
    }

      public function store(Request $request)
    {
        $users = User::where('email', $request->email)->count();
        // if ($request->password != $request->repassword) {
        //     return back()->with(['error' => 'Password did not much']);
        // }
        if ($users > 0) {
            return back()->with(['error' => 'Duplicate Email']);
        } else {
            User::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'email' => $request->email,
                'cNumber' => $request->cNumber,
                'role' => $request->role,
                'clinic_id' => $request->clinic_id,
                'branch_id' => $request->branch_id,
                'avatar' => asset('app-assets/images/avatar/concierge.jpg'),
                'password' => bcrypt($request->password),
                'expired_at' => $request->expirationDate
            ]);

            return back()->with(['success' => 'Added Successfully']);
        }
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($this->data($request));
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
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'cNumber' => $request->cNumber,
            'role' => $request->role,
            'clinic_id' => $request->clinic_id,
            'branch_id' => $request->branch_id,
        ];
    }
}
