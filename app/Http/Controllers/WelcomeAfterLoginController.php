<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeAfterLoginController extends Controller
{
    /**
     * Menampilkan halaman selamat datang setelah login.
     */
    public function index()
    {
        return view('welcome_after_login');
    }
}