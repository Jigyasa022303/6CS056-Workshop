<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    // Convert email to lowercase
    $request->merge([
        'email' => strtolower(trim($request->email))
    ]);

    $credentials = $request->validate([
        'email' => 'required|email:rfc',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->route('courses.index');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}

    public function showRegister()
    {
        return view('auth.register');
    }

 public function register(Request $request)
{
    $request->merge([
        'email' => strtolower(trim($request->email))
    ]);

    $validated = $request->validate([
        'name' => 'required|string|max:255',

        'email' => 'required|email:rfc|unique:users,email',

        'password' => [
            'required',
            'confirmed',
            Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => $validated['password'],
    ]);

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->route('courses.index');
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
