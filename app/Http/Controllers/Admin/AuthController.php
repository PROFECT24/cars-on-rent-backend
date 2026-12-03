<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function setup() { abort_if(User::exists(), 404); return view('admin.setup'); }
    public function storeSetup(Request $request) {
        abort_if(User::exists(), 404);
        $data = $request->validate(['name'=>['required','string','max:120'], 'email'=>['required','email','max:255','unique:users,email'], 'password'=>['required','confirmed','min:12']]);
        $user = User::create($data + ['role'=>'admin', 'is_active'=>true]);
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }
    public function login() { return view('admin.login'); }
    public function authenticate(Request $request) {
        $credentials = $request->validate(['email'=>['required','email'], 'password'=>['required','string']]);
        if (!Auth::attempt($credentials, $request->boolean('remember')) || !Auth::user()?->is_active) { Auth::logout(); return back()->withErrors(['email'=>'These credentials are not valid.'])->onlyInput('email'); }
        $request->session()->regenerate(); return redirect()->intended(route('admin.dashboard'));
    }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('admin.login'); }
}
