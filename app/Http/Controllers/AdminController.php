<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Config;

class AdminController extends Controller
{
    public function showHome()
    {
        $h1 = Config::get('home_h1', 'Título por defecto');
        return view('home', compact('h1'));
    }
    public function edit()
    {
        $h1 = Config::get('home_h1', '');
        return view('admin.edit', compact('h1'));
    }
    public function update(Request $request)
    {
        $request->validate(['home_h1' => 'required|string|max:255',]);
        Config::updateOrCreate(['key' => 'home_h1'], ['value' => $request->input('home_h1')]);
        return redirect()->route('admin.edit')->with('status', 'Título guardado correctamente.');
    }
}
