<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller{



    public function SupperAdminLogin(){
        return view('backend.supper_admin_login');
    }


    public function dashboard(){
        return view('backend.home');
    }


    public function Login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role !== 'supper_admin') {
                Auth::logout();
                return redirect()->route('supperadmin.login')->withErrors(['email' => 'You are not authorized as Super Admin']);
            }

            return redirect()->route('dashboard.supperadmin');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }



    //____________Supper Admin Profile___________//

    public function SupperAdminProfile(){
        $id = Auth::user()->id;
        $AdminProfileData = User::find($id);
        return view('backend.supper_admin_profile', compact('AdminProfileData'));
    }


        //_____________Supper Admin Profile Update______________//

    public function SupperAdminProfileUpdate(Request $request, $id){

        $user = DB::table('users')->where('id', $id)->first();

        $adminPath = $user->photo;

        // Handle profile image
        if ($request->hasFile('photo')) {
            if ($adminPath && File::exists(public_path($adminPath))) {
                File::delete(public_path($adminPath));
            }

            $file = $request->file('photo');
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/supper_admin_image'), $name);
            $adminPath = 'uploads/supper_admin_image/' . $name;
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

    public function SupperAdminPasswordUpdate(Request $request){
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
