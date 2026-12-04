<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthControler extends Controller
{
    public function showRegister()
    {
        return view("auth.register");
    }
    public function regPost(Request $request)
    {
        $data = $request->validate([
            'name' => 'request|strind|max:255',
            'login' => 'request|strind|min:6|regex:/^[a-zA-z0-9]+$/|unique:users,login',
            'email' => 'request|email|unique:users,email',
            'phone' => 'request|strind',
            'password' => 'request|strind|min:8',
        ],[
            'login.min'=> 'Логин должен быть длиной больше 6 символов',
            'login.regex'=> 'Логин должен содержать только латинские буквы и цифры',
            'login.unique'=> 'Данный логин уже занят',
            'password.min' => 'Пароль должен быть минимум 8 символов'
        ]);
        User::create($data);
        return redirect()->route('auth.auth');
    }
    public function showAuth()
    {
        return view("auth.auth");
    }
    public function authPost(Request $request)
    {
        $data = $request->validate([
            'login' => 'request|strind|min:6|regex:/^[a-zA-z0-9]+$/|unique:users,login',
            'password' => 'request|strind|min:8',
        ]);
        if (Auth::attempt($data)){
            $request->session()->regenerate();
                if(Auth::user()->is_admin){
                    return redirect()->route('admin.index');
                }
            return redirect()->route('dashboard');
        }
        return back();
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('auth.auth');
    }

    
}
