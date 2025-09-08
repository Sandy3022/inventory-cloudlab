<?php

namespace App\Http\Controllers\Myaccount;

use App\Http\Controllers\Controller;
use App\Http\Requests\Members\CreateRequest;
use App\Http\Requests\Members\UpdateRequest;
use App\Repositories\AuditTrail;
use Illuminate\Http\Request;
use App\Models\User;
use App\MemberStatus;
use App\Models\departments;
use Image;
use Illuminate\Support\Facades\Hash;


class MyprofileController extends Controller
{
    protected $users;
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {

        $myprofile = User::where('id', auth()->user()->id)->first();
        $department = departments::where('id', auth()->user()->department)->first();
        // $designation = Designations::where('id', auth()->user()->designation)->first();

        // $designations = Designations::fetch()->get();
        $departments = Departments::fetch()->get();

        return view('profile.index')->with([
            'myprofile' => $myprofile,
            'department' => $department,
            'departments' => $departments,


        ]);
    }
    public function update(Request $request, $id)
    {

        if ($request->type == 'general') {
            $myprofile = User::where('id', auth()->user()->id)->first();

            $userProfile = User::findOrFail($id);

            $currentAvatar = $userProfile->avatar;
            $path = public_path('profile/avatar/');
            $paths = asset('profile/avatar/');

            if (empty(request()->avatar)) {
                $userProfile->avatar = $currentAvatar;
            } else if (request()->avatar != $currentAvatar) {
                $avatar = request()->file('avatar');
                $filename = time() . '.' . $avatar->getClientOriginalExtension();

                Image::make($request->avatar)->resize(400, 400)->save($path . $filename);

                $uploadedAvatar = $paths . '/' . $filename;
                $userAvatar = $path . $currentAvatar;
                if (file_exists($userAvatar)) {
                    @unlink($userAvatar);
                }

                $userProfile->update(['avatar' => $uploadedAvatar]);
            }
            $userProfile->update($this->data($request));

            return back()->with([
                'success' => 'Update Successfully Successfully',
                'myprofile' => $this->myprofile,
            ]);
        } elseif ($request->type == 'changepass') {

            $this->myprofile = User::where('id', auth()->user()->id)->first();

            $string = $request->oldpswd;
            $hash = auth()->user()->password;

            if (Hash::check($string, $hash)) {

                if ($request->newpswd == $request->password) {
                    $userProfile = User::findOrFail($id);
                    // $userProfile->password = Hash::make($request->password);
                    $userProfile->update([
                        'password' => Hash::make($request->password),
                    ]);
                    return back()->with([
                        'success' => 'Change Password  Successfully',
                        'myprofile' => $this->myprofile,
                    ]);
                } else {
                    return back()->with([
                        'error' => 'password did not much',
                        'myprofile' => $this->myprofile,
                    ]);
                }
            } else {
                return back()->with([
                    'error' => 'Incorrect Password',
                    'myprofile' => $this->myprofile,
                ]);
            }
        } else {

            $this->myprofile = User::where('id', auth()->user()->id)->first();

            if ($request->pin == $request->newpin) {
                $userProfile = User::findOrFail($id);
                $userProfile->pin = $request->pin;
                $userProfile->update();
                return back()->with([
                    'success' => 'Change Pin  Successfully',
                    'myprofile' => $this->myprofile,
                ]);
            } else {
                return back()->with([
                    'error' => 'Pin did not much',
                    'myprofile' => $this->myprofile,
                ]);
            }
        }
    }

    protected function data($request)
    {
        return [
            'lname'          => $request->lname,
            'fname'         => $request->fname,
            'mname'        => $request->mname,
            'birthday'        => $request->birthday,
            'gender'        => $request->gender,
            'address'        => $request->address,
            'cNumber'       => $request->cNumber,
            // 'avatar'   => $request->avatar,
            // 'password'      => Hash::make($request->password),
        ];
    }
}
