<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;

class NavController extends Controller
{
 
    public function about(){
        return view('user.about');
    }
        public function contact(){
        return view('user.contact');
    }
}
