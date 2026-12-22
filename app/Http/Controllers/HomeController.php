<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function course(){
        return view('admin.course');
    }
    public function login(){
        return view('login');
    }
}
