<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MerekMotor;
use Illuminate\Http\Request;

class MerekMotorController extends Controller
{
    public function index()
    {
        $mereks = MerekMotor::withCount('spareparts')->latest()->paginate(10);
        return view('backend.merek-motor.index', compact('mereks'));
    }

    public function create()
    {
        return view('backend.merek-motor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_merek' => 'required|max:100|unique:merek_motors',
        ]);

        MerekMotor::create($request->all());
        return redirect()->route('backend.merek-motor.index')->with('success', 'Merek motor berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $merek = MerekMotor::findOrFail($id);
        return view('backend.merek-motor.edit', compact('merek'));
    }

    public function update(Request $request, string $id)
    {
        $merek = MerekMotor::findOrFail($id);
        $request->validate([
            'nama_merek' => 'required|max:100|unique:merek_motors,nama_merek,' . $id,
        ]);

        $merek->update($request->all());
        return redirect()->route('backend.merek-motor.index')->with('success', 'Merek motor berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $merek = MerekMotor::findOrFail($id);
        if ($merek->spareparts()->count() > 0) {
            return redirect()->route('backend.merek-motor.index')->with('error', 'Merek masih digunakan oleh sparepart!');
        }
        $merek->delete();
        return redirect()->route('backend.merek-motor.index')->with('success', 'Merek motor berhasil dihapus!');
    }
}
