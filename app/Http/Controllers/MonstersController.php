<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Monster;

class MonstersController extends Controller
{
    public function index()
    {
        return view("monsters.index", [
            "monsters" => Monster::orderBy('id', 'desc')->take(9)->get()
        ]);
    }
    public function show(Monster $monster)
    {
        return view("monsters.show", compact("monster"));
    }
}
