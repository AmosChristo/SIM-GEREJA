<?php

namespace App\Http\Controllers;

use App\Models\WartaJemaat;
use Illuminate\Http\Request;

class WartaJemaatController extends Controller
{
    public function index()
    {
        $wartas = WartaJemaat::latest()->get();
        //dd(WartaJemaat::all());//untuk debug
        return view('warta.index', compact('wartas'));
    }

    public function show($id)
    {
        $warta = WartaJemaat::findOrFail($id); // ambil data berdasarkan id
        return view('warta.show', compact('warta'));
    }
}
