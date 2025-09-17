<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        return view('admin.login');
    }

    public function auth(Request $request){
        $validation = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required',
        ]);
        if(Auth::attempt($validation)){
            return redirect()->intended('/admindash');
        }
        return redirect()->back()->with('message','Login Failed');
    }
    public function logout(Request $request){
        Auth::logout();
        return redirect('/admin/login');
    }
    public function member(){
        return view('login-member');
    }

    public function authmember(Request $request){
        $validation = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required',
        ]);
        if(Auth::attempt($validation)){
            return redirect()->intended('/');
        }
        return redirect()->back()->with('message','Login Failed');
    }
    public function memberlogout(Request $request){
        Auth::logout();
        return redirect('/member/login');
    }
}
