<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Faza";
        $email = "fazaamalya@gmail.com";
        $bio = "Saya adalah seorang mahasiswa Teknik Informatika";
        return view('profile', compact('nama', 'email', 'bio'));
    }
}
