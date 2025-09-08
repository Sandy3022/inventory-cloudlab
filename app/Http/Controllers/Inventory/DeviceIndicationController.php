<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\ExportExcelEmployee;
use App\Http\Controllers\Controller;
use App\Models\crews;
use App\Models\crewStores;
use App\Models\otpCrews;
use App\Models\provinces;
use Illuminate\Http\Request;
use Image;
use Maatwebsite\Excel\Facades\Excel;

class DeviceIndicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $devices = crewStores::fetch()->get();
        return view('inventory.device-indication.index')->with([
           'devices' => $devices,
        ]);
    }



    public function store(Request $request)
    {
        $currentImage = $request->image;
        if ($currentImage != null) {
            $path = public_path('crews/');
            $paths = asset('crews/');
            $image = request()->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            Image::make($request->image)->resize(268, 298)->save($path . $filename);

            $uploadedAvatar = $paths . '/' . $filename;
            $userAvatar = $path . $currentImage;
            if (file_exists($userAvatar)) {
                @unlink($userAvatar);
            }
        } else {
            $uploadedAvatar = 'images/user.jpg';
        }

        $otpTotal = crews::fetch()->where('cNumber', $request->cNumber)->count();
        $refNo = 'Ref-' . str_pad(mt_rand(0, 999999), 1, '0', STR_PAD_LEFT);

        if ($otpTotal > 0) {
            return back()->with(['error' => 'Duplicate Entry']);
        } else {

            crews::create([
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'suffix' => $request->suffix,
                'birthday' => $request->birthday,
                'store' => $request->store,
                'email' => $request->email,
                'cNumber' => $request->cNumber,
                'position' => $request->position,
                'department' => $request->department,
                'presentProvince' => 0,
                'presentCity' => 0,
                'presentBrgy' => 0,
                'presentHouse' => 0,
                'permanentProvince' => 0,
                'permanentCity' => 0,
                'permanentBrgy' => 0,
                'permanentHouse' => 0,
                'image' => $uploadedAvatar,
                'refNo' => $refNo,
            ]);

            return back()->with(['success' => 'Added successfully']);
        }
    }

    public function update(Request $request, $id)
    {
        $this->crew = crews::findOrFail($id);

        $currentImage = $request->image;
        if ($currentImage != null) {
            $path = public_path('crews/');
            $paths = asset('crews/');
            $image = request()->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            Image::make($request->image)->resize(268, 298)->save($path . $filename);

            $uploadedAvatar = $paths . '/' . $filename;
            $userAvatar = $path . $currentImage;
            if (file_exists($userAvatar)) {
                @unlink($userAvatar);
            }
        } else {
            $uploadedAvatar = $this->crew->image;
        }


        $this->crew->update([
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'suffix' => $request->suffix,
            'birthday' => $request->birthday,
            'store' => $request->store,
            'email' => $request->email,
            'cNumber' => $request->cNumber,
            'position' => $request->position,
            'department' => $request->department,
            // 'presentProvince' => $request->presentProvince,
            // 'presentCity' => $request->presentCity,
            // 'presentBrgy' => $request->presentBrgy,
            // 'presentHouse' => $request->presentHouse,
            // 'permanentProvince' => $request->permanentProvince,
            // 'permanentCity' => $request->permanentCity,
            // 'permanentBrgy' => $request->permanentBrgy,
            // 'permanentHouse' => $request->permanentHouse,
            'image' => $uploadedAvatar,
            'refNo' => $this->crew->refNo,
        ]);


        return back()->with(['success' => 'Update Successfully']);
    }

    public function destroy($id)
    {
        $this->category = crews::findOrFail($id);
        $this->category->delete();

        return back()->with(['success' => 'Delete Successfully ']);
    }

    public function exportExcelEmployee(Request $request)
    {

        return Excel::download(new ExportExcelEmployee($request), 'Export Employee' . date('Y-m-d H:i:s') . '.csv');
        return back()->with(['success' => 'Export Successfully']);
    }
    public function exportPDFEmployee(Request $request)
    {

        if ($request->employeeName == '' && $request->employeeStore == '') {
            $crews = crews::fetch()->get();
        } else {
            $crews = crews::fetch()
                ->whereRaw(
                    "TRIM(CONCAT(fname, ' ', lname)) like '%{$request->employeeName}%'"
                )
                ->where('store',  $request->employeeStore != 'ALL' ? $request->employeeStore : '!=', '')->get();
        }

        $pdf = \PDF::loadView('employee.all-employee.pdf', compact('crews'))->save('employee-qrcode-' . date('Y-m-d') . '.pdf');
        return $pdf->download('employee-qrcode-' . date('Y-m-d') . '.pdf');

        // return Excel::download(new ExportExcelEmployee($request), 'Export Employee' . date('Y-m-d H:i:s') . '.csv');
        // return back()->with(['success' => 'Export Successfully']);
    }
}
