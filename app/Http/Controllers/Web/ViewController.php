<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function index()
    {
        return view('web/index');
    }

    public function sobre()
    {
        return view('web/sobre');
    }

    public function dashboard()
    {
        return view('web/dashboard');
    }
}
