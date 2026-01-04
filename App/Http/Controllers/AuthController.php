<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /* LOGIN VIEW */
    public function showLogin()
    {
        return view('auth.login');
    }

    /* REGISTER VIEW */
    public function showRegister()
    {
        return view('auth.register');
    }

    /* REGISTER LOGIC */
    public function register(Request $request)
{
    $request->validate(
        [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ],
        [
            'name.required' => 'الاسم إجباري',
            'email.required' => 'البريد الإلكتروني إجباري',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'هذا البريد مستعمل من قبل',
            'password.required' => 'كلمة المرور إجبارية',
            'password.min' => 'كلمة المرور خاصها تكون 6 أحرف على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]
    );

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')
        ->with('success', 'تم إنشاء الحساب بنجاح');
}



    /* LOGIN LOGIC */
 public function login(Request $request)
{
    $request->validate(
        [
            'email' => 'required|email',
            'password' => 'required',
        ],
        [
            'email.required' => 'البريد الإلكتروني إجباري',
            'email.email' => 'صيغة البريد غير صحيحة',
            'password.required' => 'كلمة المرور إجبارية',
        ]
    );

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->route('home');
    }

    return back()->withErrors([
        'login' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
    ]);
}




    /* LOGOUT */
   //hadi jdida
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}








}


