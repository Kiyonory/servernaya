<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create() {
        return view('auth.signin');
    }

    public function signup() {
         return view('auth/signup');
    }

    public function registration(Request $request){
        $request->validate([
            'name' => 'required',
            'email'=> 'email|required|unique:users',
            'password' => 'required|min:6',
        ], [
            'name.required' => 'Поле «Имя» обязательно для заполнения.',
            'email.required' => 'Поле «Почта» обязательно для заполнения.',
            'email.email' => 'Поле «Почта» должно быть действительным адресом электронной почты.',
            'email.unique' => 'Пользователь с такой почтой уже зарегистрирован.',
            'password.required' => 'Поле «Пароль» обязательно для заполнения.',
            'password.min' => 'Пароль должен содержать не менее :min символов.',
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        return redirect()->route('login');
    }
    public function login(){
        return view('auth.login');
    }

    public function authenticate(Request $request){
        $credentials = $request->validate([
            'email'=> 'email|required',
            'password'=>'required|min:6'
        ]);

        if(Auth::attempt($credentials, $request->remember)){
            $request->session()->regenerate();
            
            // Создаём Sanctum токен для аутентификации
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;
            $request->session()->put('sanctum_token', $token);
            
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email'=>'Предоставленные учетные данные не соответствуют нашим записям.',
        ])->onlyInput('email');
    }    
    public function logout(Request $request) {
        // Удаляем все Sanctum токены пользователя
        if (Auth::check()) {
            $user = Auth::user();
            $user->tokens()->delete();
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
