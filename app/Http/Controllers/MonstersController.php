<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Monster;
use App\MonsterType;
use ResourceBundle;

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

    public function create()
    {
        $types = MonsterType::get();
        return view("monsters.create", compact("types"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => "required|String|max:255",
            "type" => "required|exists:monster_types,id",

        ]);
        // mettre une valeur par défaut dans les champs qui doivent être rempli
        $validated['type_id'] = $validated['type'];
        unset($validated['type']);
        $validated['pv'] = 100;
        $validated['attack'] = 100;
        $validated['defense'] = 100;

        Monster::create($validated);

        return redirect()->route('monsters.index');
    }
}
