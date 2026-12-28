<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LodgeController extends Controller
{
    public function index()
    {
        return view('lodge');
    }

    public function show($id)
    {
        return view('lodges.show', compact('id'));
    }
}