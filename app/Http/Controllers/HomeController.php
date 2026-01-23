<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Monster;

class HomeController extends Controller
{
    // /**
    //  * Create a new controller instance.
    //  *
    //  * @return void
    //  */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    // /**
    //  * Show the application dashboard.
    //  *
    //  * @return \Illuminate\Contracts\Support\Renderable
    //  */
    // public function index()
    // {
    //     return view('home');
    // }

    public function home()
    {
        return view("pages.home", [
            "randMonster" => Monster::all()->random(),
            "threeLastMonsters" => Monster::orderBy('created_at', 'desc')->limit(3)->get()
        ]);
    }
}
