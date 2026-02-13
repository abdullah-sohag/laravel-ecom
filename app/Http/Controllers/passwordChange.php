<?php

namespace App\Http\Controllers;

class passwordChange extends Controller
{
    public function index()
    {
        return view('auth.change-password');
    }
}
