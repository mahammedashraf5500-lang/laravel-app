<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login_form(){
        return view('dashboard.pages.login');
    }

    public function login_check(Request $request){
        if(Auth::guard('dash')->attempt($request->except('_token'))){
            return to_route('dashboard.index'); 
        }else{
            return to_route('admin.login.form');
        }
    }

        public function logout(){
        Auth::guard('dash')->logout();
        return to_route('admin.login.form');
    }
}
