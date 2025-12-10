<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddService;

class AddServiceController extends Controller
{
    public function addservice(){
        return view('addService');
    }
}
