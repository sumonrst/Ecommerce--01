<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class LoginWidthGoogleController extends Controller
{
     public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // public function handleGoogleCallback()
    // {
    //     try {

    //         $user = Socialite::driver('google')->user();
    //         //$googleUser = Socialite::driver('google')->stateless()->user();

    //         $finduser = User::where('google_id', $user->id)->first();

    //         if($finduser){

    //             Auth::login($finduser);

    //             return redirect()->intended('user/dashboard');

    //         }else{
    //             $newUser = User::create([
    //                 'name' => $user->name,
    //                 'email' => $user->email,
    //                 'google_id'=> $user->id,
    //                 'password' => encrypt('123456dummy')
    //             ]);

    //             Auth::login($newUser);

    //             return redirect()->intended('user/dashboard');
    //         }

    //     }  catch (Exception $e) {
    //         return redirect()->route('login')->with('error', 'Login failed: ' . $e->getMessage());
    //     }
    // }


    public function handleGoogleCallback()
    {
        try {
            //$googleUser = Socialite::driver('google')->stateless()->user();
            $googleUser = Socialite::driver('google')->user();
            // অথবা stateful হলে ->user();

            // user খুঁজে নেই কিনা email বা google_id দিয়ে
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $googleUser->getEmail())
                        ->first();

            if ($user) {
                // if have user then update
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'name' => $user->name ?: $googleUser->getName(),
                    'email' => $user->email ?: $googleUser->getEmail(),
                ]);
            } else {
                // নতুন ইউজার তৈরি
                $user = User::create([
                    'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'User',
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    // password বাধ্যতামূলক হলে random সেট করুন
                    'password' => bcrypt(Str::random(16)),
                ]);
            }

            Auth::login($user, true);

            return redirect()->intended('/user/dashboard'); // ইচ্ছেমত রিডাইরেক্ট দিন
        } catch (\Exception $e) {
            // লগ বা ডিবাগ করুন
            return redirect('/login')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }


}
