<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    function index() {
        $nama = "Faya";
        $status = true;
        return view('halo', compact('nama', 'status'));
    }
}
