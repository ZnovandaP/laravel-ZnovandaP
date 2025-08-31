<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserService
{
  public function authenticate(Request $request)
  {
    $credentials = $request->validate([
      'username' => 'required|string|min:3',
      'password' => 'required|string|min:8',
    ]);

    $login = Auth::attempt($credentials);

    if (!$login) {
      return back()->withErrors([
        'login' => 'The provided credentials do not match our records.',
      ]);
    }

    $request->session()->regenerate();
    return redirect()->intended(route('home'));
  }

  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
  }
}

