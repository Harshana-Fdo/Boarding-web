<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    // User ව Google එකට යොමු කිරීම
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Google එකෙන් දත්ත ලැබුණු පසු ක්‍රියාත්මක වන කොටස
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // දැනටමත් මේ Email එකෙන් User කෙනෙක් ඉන්නවද බලනවා
            $user = User::where('email', $googleUser->email)->first();

            if($user){
                // ඉන්නවා නම් කෙලින්ම Login කරනවා
                Auth::login($user);
            }else{
                // නැත්නම් අලුත් User කෙනෙක් හදනවා
                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id'=> $googleUser->id,
                    'password' => encrypt('123456dummy') // API එකකින් නිසා dummy password එකක් දානවා
                ]);

                Auth::login($newUser);
            }

            return redirect()->intended('dashboard');

        } catch (Exception $e) {
            return redirect('login')->with('error', 'Something went wrong!');
        }
    }
}
