<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CuacaEventController extends Controller
{
    public function index()
    {
        return view('cuaca-event');
    }
}
