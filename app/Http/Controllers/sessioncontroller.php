<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class sessioncontroller extends Controller
{
    function log(){
        return view("session/log");
    }

    function login(Request $request){
        $request->validate([
            'username'=>'required',
            'password'=>'required'
        ], [
            'username.required'=>'username harus diisi',
            'password.required'=>'password harus diisi',
        ]);

        $infolgn = [
            'username'=>$request->username,
            'password'=>$request->password
        ];

        if(Auth::attempt($infolgn)){
            return 'success!';
        }else{
            return 'Failed!';
        }
    }
}
