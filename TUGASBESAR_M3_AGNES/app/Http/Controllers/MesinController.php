<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    public function index()
    {
        $mesin = Mesin::all();

        return view('mesin.index', compact('mesin'));
    }

    public function create()
    {
        return view('mesin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'merek' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|string|max:30',
        ]);

        Mesin::create($data);

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mesin = Mesin::findOrFail($id);

        return view('mesin.edit', compact('mesin'));
    }

    public function update(Request $request, $id)
    {
        $mesin = Mesin::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'merek' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|string|max:30',
        ]);

        $mesin->update($data);

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mesin = Mesin::findOrFail($id);

        $mesin->delete();

        return redirect()->route('mesin.index')
            ->with('success', 'Data mesin berhasil dihapus.');
    }

    public function apiIndex()
    {
        $mesin = Mesin::all();

        return response()->json([
            'data' => $mesin
        ]);
    }
}
