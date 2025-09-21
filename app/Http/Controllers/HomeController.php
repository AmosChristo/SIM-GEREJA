<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Home;


class HomeController extends Controller
{
    public function index()
    {
        $home = Home::first(); // ambil data homes pertama
        return view('frontend.home', compact('home'));
    }
}
