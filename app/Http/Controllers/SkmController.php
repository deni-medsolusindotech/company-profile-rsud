<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SkmController extends Controller
{
    public function index(){
        return view('skm/index');
    }
    public function save(Request $skm){
        dd($skm);
    }
}
