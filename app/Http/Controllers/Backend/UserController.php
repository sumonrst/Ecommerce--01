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

class UserController extends Controller{

    public function User(){
        return view('frontend.user_dashbord.user_dashbord');
    }


    //_________user profile__________//

    public function UserInfo(){
        $id = Auth::user()->id;
        $UserProfileData = User::find($id);
        return view('frontend.user_dashbord.update_user_info', compact('UserProfileData'));
    }


    //_________user profile Update__________//

    public function UserProfileUpdate(Request $request, $id){
        $user = DB::table('users')->where('id', $id)->first();

        $UserPath = $user->photo;
         // Handle profile image
        if ($request->hasFile('photo')) {
            if ($UserPath && File::exists(public_path($UserPath))) {
                File::delete(public_path($UserPath));
            }

            $file = $request->file('photo');
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/user_image'), $name);
            $UserPath = 'uploads/user_image/' . $name;
        }

        // Update post record
        DB::table('users')->where('id', $id)->update([
            'name'              => $request->name,
            // 'nameslug'          => Str::slug($request->name),
            'username'          => $request->username,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'address'           => $request->address,
            'gender'           => $request->gender,
            'photo'             => $UserPath,
            'updated_at'        => now(),
        ]);

        $notification = array('message' => 'User Profile Update successfully.', 'alert-type' => 'success');
        return back()->with($notification);
    }


    //_________user profile __________//

    public function UserProfile(){
        return view('frontend.user_dashbord.user_profile');
    }


    //_________user Password Change __________//

    public function UserPasswordChange(){
        return view('frontend.user_dashbord.user_password_change');
    }


    //_________user Password Change __________//

    public function UserPasswordUpdate(Request $request){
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
            'message' => 'User Password Update successfully.',
            'alert-type' => 'success'
        );

        return back()->with($notification);
    }










}
