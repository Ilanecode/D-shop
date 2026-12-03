<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // Aucun compte en base : on force la création du premier admin
        if (User::count() === 0) {
            return redirect()->route('admin.register')
                ->with('info', 'Bienvenue sur D-shop ! Créez votre compte administrateur pour commencer.');
        }

        return $this->authView();
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return $this->authView();
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('name', $credentials['login'])
                    ->orWhere('email', $credentials['login'])
                    ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Bienvenue sur votre espace Admin D-shop, ' . $user->name . ' !');
        }

        return back()
            ->withErrors(['login' => 'Nom d\'utilisateur ou mot de passe incorrect.'])
            ->onlyInput('login');
    }

    public function register(Request $request)
    {
        $isFirstAdmin = User::count() === 0;

        $rules = [
            'name'     => 'required|string|max:255|unique:users,name',
            'email'    => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];

        // Le code d'invitation est obligatoire dès qu'un premier admin existe
        if (! $isFirstAdmin) {
            $rules['invitation_code'] = ['required', function ($attribute, $value, $fail) {
                $expected = (string) config('app.admin_invite_code');
                if ($expected === '' || ! hash_equals($expected, (string) $value)) {
                    $fail('Code d\'invitation invalide.');
                }
            }];
        }

        $request->validate($rules, [
            'name.unique'              => 'Ce nom d\'administrateur est déjà utilisé.',
            'password.min'             => 'Le mot de passe doit comporter au moins 8 caractères.',
            'password.confirmed'       => 'La confirmation du mot de passe ne correspond pas.',
            'invitation_code.required' => 'Le code d\'invitation est obligatoire.',
        ]);

        $email = $request->filled('email')
            ? $request->email
            : Str::slug($request->name, '.') . '@dshop.ci';

        if (User::where('email', $email)->exists()) {
            $email = Str::slug($request->name, '.') . '_' . time() . '@dshop.ci';
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $email,
            'password' => $request->password, // haché automatiquement par le cast "hashed"
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Compte administrateur créé avec succès ! Bienvenue ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }

    /** Vue unique pour connexion + inscription */
    private function authView()
    {
        return view('admin.auth.index', [
            'firstAdmin' => User::count() === 0,
        ]);
    }
}