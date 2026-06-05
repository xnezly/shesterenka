<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'login' => 'required|unique:users,login|min:6|regex:/^[a-zA-Z0-9]+$/',
            'password' => 'required|min:8',
            'name' => 'required|regex:/^[а-яёА-ЯЁ]+$/u',
            'phone' => 'required',
            'email' => 'required|email',
        ]);
       $user =  User::create([
            'login'=>$request->login,
            'password'=>Hash::make($request->password),
            'name'=>$request->name,
            'phone'=>$request->phone,
            'email'=>$request->email,
        ]);
        Auth::login($user);
        return redirect()->route('cabinet');
    }

    public function loginForm(){
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);
        Auth::attempt([
            'login'=>$request->login,
            'password'=>$request->password,
        ]);
        return redirect()->route('cabinet');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function cabinet()
    {
        $applications = Application::where('user_id', Auth::id())->get();
        $applicationAll = Application::paginate(4);
        $statuses = Status::all();
        if(Auth::user()->is_admin){
            return view('admin.cabinet', compact( 'applicationAll', 'statuses'));
        } else {
            return view('users.cabinet', compact( 'applications'));
        }
    }
}
