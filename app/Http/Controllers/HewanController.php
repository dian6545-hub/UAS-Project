<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hewan;

class HewanController extends Controller
{
    public function index()
    {
        $hewan = Hewan::all();
        return view('hewan.index', compact('hewan'));
    }

    public function create()
    {
        return view('hewan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'spesies' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        Hewan::create([
            'nama' => $request->nama,
            'spesies' => $request->spesies,
            'jenis' => $request->jenis,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('hewan.index')
            ->with('success', 'Hewan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $hewan = Hewan::findOrFail($id);
        return view('hewan.edit', compact('hewan'));
    }

    public function update(Request $request, $id)
    {
        $hewan = Hewan::findOrFail($id);

        $hewan->update($request->all());

        return redirect()->route('hewan.index');
    }

    public function destroy($id)
    {
        Hewan::findOrFail($id)->delete();
        return redirect()->route('hewan.index');
    }
}
