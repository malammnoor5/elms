<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function login() {
        return view('auth.login');
    }

    function loginPost(LoginUserRequest $request) {
        // dd($request->all());

        $credentials = $request->only('email', 'password');
        $remember_me = $request->filled('remember');
        if (Auth::attempt($credentials, $remember_me)){
            $request->session()->regenerate();
            if($request->user()->roles == 'admin'){
                return redirect()->route('admin.dasboard');
            }
            elseif($request->user()->roles == 'employee'){
                //return
            }
        }
        // Session()->flash('error', 'Invalid credentials');
        // $request->session()->flash('error', 'Invalid credentials');
        return redirect()->back()->with('error', 'Incorrect password');
    }
}
