<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('email', $googleUser->email)->first();

        if (!$user) {

            $user = User::create([

                'name' => $googleUser->name,

                'email' => $googleUser->email,

                'google_id' => $googleUser->id,

                'password' => bcrypt(rand()),

            ]);
        }

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function dashboard()
{
    return view('dashboard');
}
}