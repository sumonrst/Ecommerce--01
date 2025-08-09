<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller{

    //________Admin Profile Dashbord________//
    public function AdminDashboard(){
        return view('admin.index');
    }



    //___________Admin Profile Show______________//

    public function AdminProfile(){
        $id = Auth::user()->id;
        $AdminProfileData = User::find($id);
        return view('admin.admin_profile', compact('AdminProfileData'));
    }



    //_____________Admin Profile Update______________//

    public function AdminProfileUpdate(Request $request, $id){

        $user = DB::table('users')->where('id', $id)->first();

        $adminPath = $user->photo;

        // Handle profile image
        if ($request->hasFile('photo')) {
            if ($adminPath && File::exists(public_path($adminPath))) {
                File::delete(public_path($adminPath));
            }

            $file = $request->file('photo');
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/admin_image'), $name);
            $adminPath = 'uploads/admin_image/' . $name;
        }


        // Update post record
        DB::table('users')->where('id', $id)->update([
            'name'              => $request->name,
            // 'nameslug'          => Str::slug($request->name),
            'username'          => $request->username,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'address'           => $request->address,
            'photo'             => $adminPath,
            'updated_at'        => now(),
        ]);

        $notification = array('message' => 'Admin Profile Update successfully.', 'alert-type' => 'success');
        return back()->with($notification);
    }


    //_____________Admin Password Update______________//

    public function AdminPasswordUpdate(Request $request){
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:5|confirmed',
        ]);

        $adminId = Auth::user()->id;

        $currentPassword = DB::table('users')->where('id', $adminId)->value('password');

        if (!Hash::check($request->old_password, $currentPassword)) {
            return back()->with('error', 'Olid password does not match.');
        }

        DB::table('users')->where('id', $adminId)->update([
            'password' => Hash::make($request->new_password),
            'updated_at' => now(),
        ]);

        $notification = array(
            'message' => 'Admin Password Update successfully.',
            'alert-type' => 'success'
        );

        return back()->with($notification);
    }







}
