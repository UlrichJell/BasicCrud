<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Costumer;

class CostumerController extends Controller
{
    public function index()
    {
        $costumers = Costumer::orderBy('birthday', 'desc')->paginate(10);

        return view('costumers.index', ['costumers' => $costumers]);
    }

    public function create()
    {
        return view('costumers.create', []);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string',
            'telephone' => 'required|string|regex:/^[0-9]+$/',
            'birthday' => 'required'
        ]);

        Costumer::create($validated);
        return redirect()->route('costumers.index')->with('success','Costumer created!');
    }

    public function destroy(Costumer $costumer)
    {
        $costumer->delete();

        return redirect()->route('costumers.index')->with('success','Costumer deleted!');
    }
}