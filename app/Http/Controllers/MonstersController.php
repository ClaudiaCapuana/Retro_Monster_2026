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
        $monsters = Monster::orderBy('created_at', 'desc')->paginate(9);

        return view('monsters.index', compact('monsters'));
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
        // correspondance entre le form et la colone de DB
        $validated['type_id'] = $validated['type'];
        unset($validated['type']);
        // mettre une valeur par défaut dans les champs qui doivent être rempli

        $validated['pv'] = 100;
        $validated['attack'] = 100;
        $validated['defense'] = 100;

        Monster::create($validated);

        return redirect()->route('monsters.index');
    }

    public function destroy(Monster $monster)
    {
        $monster->delete();
        return redirect()->route('monsters.index');
    }

    public function edit(Monster $monster)
    {
        $types = MonsterType::get();
        return view('monsters.edit', compact('monster', 'types'));
    }

    public function update(Request $request, Monster $monster)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|exists:monster_types,id',
        ]);

        // correspondance entre le form et la colone de DB
        $validated['type_id'] = $validated['type'];
        unset($validated['type']);

        $monster->update($validated);

        return redirect()->route('monsters.show', ['monster' => $monster->id, 'name' => $monster->name]);
    }

    public function search(Request $request)
    {
        $monsters = Monster::where('name', 'like', '%' . $request->texte . '%')
            ->orWhere('description', 'like', '%' . $request->texte . '%')
            ->paginate(9);
        return view('monsters.index', compact('monsters'));
    }
}
