<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('trello')
            ->scopes(['read', 'write'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $user = Socialite::driver('trello')->user();
            Session::put('trello_user', [
                'name' => $user->getName() ?? $user->getNickname(),
                'email' => $user->getEmail(), // Trello API might not return email depending on scope/privacy
                'id' => $user->getId(),
                'token' => $user->token,
            ]);
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Falha no login com Trello.');
        }

        return redirect('/');
    }

    public function logout(): RedirectResponse
    {
        Session::forget('trello_user');
        return redirect('/');
    }
}
