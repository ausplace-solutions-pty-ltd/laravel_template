<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index(){
        return view('dashboard');
    }

    public function inventory(){
        return view('inventory');
    }

        public function booking(){
        return view('booking');
    }
}
