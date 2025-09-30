<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class socialitecontroller extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $socialuser = Socialite::driver('google')->user();

        $registereduser = User::where("google_id", $socialuser->id)->first();

        if(!$registereduser) {
             $user = User::updateOrCreate([
            'google_id' => $socialuser->id,
        ], [
            'name' => $socialuser->name,
            'email' => $socialuser->email,
            'password' => Hash::make('123'),
            'google_token' => $socialuser->token,
            'google_refresh_token' => $socialuser->refreshToken,
        ]);

        Auth::login($user);

        return redirect('/dashboard');
        }
       Auth::login($registereduser);

        return redirect('/dashboard');
    }
}
