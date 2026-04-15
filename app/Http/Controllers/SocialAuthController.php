<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    // ==========================================
    // GOOGLE
    // ==========================================
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Utilisateur existe déjà → connecter
                Auth::login($user);
            } else {
                // Créer un nouveau compte apprenant
                $user = User::create([
                    'name'              => $googleUser->getName(),
                    'email'             => $googleUser->getEmail(),
                    'password'          => bcrypt(\Illuminate\Support\Str::random(24)),
                    'role'              => 'apprenant',
                    'statut'            => 'actif',
                    'google_id'         => $googleUser->getId(),
                    'avatar'            => $googleUser->getAvatar(),
                ]);
                Auth::login($user);
            }

            return $this->redirectByRole($user);

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Erreur de connexion avec Google.');
        }
    }

    // ==========================================
    // FACEBOOK
    // ==========================================
    public function redirectFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function callbackFacebook()
    {
        try {
            $fbUser = Socialite::driver('facebook')->user();

            $user = User::where('email', $fbUser->getEmail())->first();

            if ($user) {
                Auth::login($user);
            } else {
                $user = User::create([
                    'name'              => $fbUser->getName(),
                    'email'             => $fbUser->getEmail(),
                    'password'          => bcrypt(\Illuminate\Support\Str::random(24)),
                    'role'              => 'apprenant',
                    'statut'            => 'actif',
                    'facebook_id'       => $fbUser->getId(),
                    'avatar'            => $fbUser->getAvatar(),
                ]);
                Auth::login($user);
            }

            return $this->redirectByRole($user);

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Erreur de connexion avec Facebook.');
        }
    }

    // ==========================================
    // REDIRECT SELON ROLE
    // ==========================================
    private function redirectByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'formateur') {
            return redirect()->route('formateur.dashboard');
        } else {
            return redirect()->route('apprenant.dashboard');
        }
    }
}