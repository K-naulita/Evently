<?php
namespace App\Http\Controllers;

use App\Models\{User, Role};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c + ['status' => 'active'])) {
            $r->session()->regenerate();
            return redirect()->route(Auth::user()->home());
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function register(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'required|max:20', 'password' => 'required|min:8']);
        $u = User::create($d + ['role_id' => Role::where('role_name', 'customer')->value('id')]);
        Auth::login($u);
        return redirect()->route('customer.dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
