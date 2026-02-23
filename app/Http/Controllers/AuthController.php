<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form(){
        return view('auth.login');
    }
    
    public function login(Request $request){
    if(Auth::attempt(['username'=>$request->username,'password'=>$request->password])){
        
        // jika admin
        if(auth()->user()->role=='admin'){
            return redirect('/admin')->with('success','Login berhasil');
        }

        // jika siswa
        return redirect('/siswa')->with('success','Login berhasil');
    }

    return back()->with('error','Username / Password salah');
}


    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
    
}