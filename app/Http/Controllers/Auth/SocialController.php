<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class SocialController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectToGoogle()
    {
        return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector|mixed
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')->user();

            $user = \App\Models\User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update existing user
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);

                \Illuminate\Support\Facades\Auth::login($user);

                return redirect()->intended(route('dashboard', absolute: false));
            } else {
                // Create new user
                $newUser = \App\Models\User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'is_active' => 1,
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16)), // Dummy password
                ]);

                // Assign the Client role by default
                $newUser->assignRole('Client');

                \Illuminate\Support\Facades\Auth::login($newUser);

                return redirect()->intended(route('dashboard', absolute: false));
            }

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['email' => 'Google authentication failed: '.$e->getMessage()]);
        }
    }
}
