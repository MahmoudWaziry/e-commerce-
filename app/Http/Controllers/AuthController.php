<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function redirect(){
        if(Auth::user()->role == 'admin'){
            
            return view('admin.home');
        }else{
            return redirect('user/home');
        }
    }
}
