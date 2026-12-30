<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller {
 public function loginForm(){return view('auth.login');}
 public function login(Request $r){$credentials=$r->validate(['email'=>'required|email','password'=>'required']);if(Auth::attempt($credentials,$r->boolean('remember'))){$r->session()->regenerate();return redirect()->intended(route('home'));}return back()->withErrors(['email'=>'Email or password is incorrect.'])->onlyInput('email');}
 public function registerForm(){return view('auth.register');}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|max:120|unique:users','password'=>'required|string|min:8|confirmed']);$user=User::create($data);Auth::login($user);$r->session()->regenerate();return redirect()->route('home');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}
