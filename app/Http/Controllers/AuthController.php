<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
    public function loginForm(){return view('auth.form',['register'=>false]);}
    public function registerForm(){return view('auth.form',['register'=>true]);}
    public function login(Request $r){
        $data=$r->validate(['email'=>'required|email','password'=>'required|string|max:72']);
        if(!Auth::attempt($data)) return back()->withErrors(['email'=>'Email atau password tidak cocok.'])->onlyInput('email');
        $r->session()->regenerate();return redirect()->intended(route('dashboard'));
    }
    public function register(Request $r){
        $data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8|max:72|confirmed']);
        $user=User::create($data);Auth::login($user);$r->session()->regenerate();return redirect()->intended(route('dashboard'));
    }
    public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
