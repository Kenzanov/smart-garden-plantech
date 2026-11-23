<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    // READ: Menampilkan semua zona
    public function index()
    {
        $zones = Zone::latest()->get();

        return view('zones.index', compact('zones'));
    }

    // Menampilkan form tambah zona
    public function create()
    {
        return view('zones.create');
    }

    // CREATE: Menyimpan zona baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'plant_type' => 'required|string|max:255',
            'soil_moisture' => 'nullable|integer|min:0|max:100',
        ]);

        $validated['status'] = $request->boolean('status');

        Zone::create($validated);

        return redirect()->route('zones.index')
            ->with('success', 'Zona berhasil ditambahkan!');
    }

    // Menampilkan detail zona
    public function show(Zone $zone)
    {
        return view('zones.show', compact('zone'));
    }

    // Menampilkan form edit
    public function edit(Zone $zone)
    {
        return view('zones.edit', compact('zone'));
    }

    // UPDATE: Memperbarui zona
    public function update(Request $request, Zone $zone)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'plant_type' => 'required|string|max:255',
            'soil_moisture' => 'nullable|integer|min:0|max:100',
        ]);

        $validated['status'] = $request->boolean('status');

        $zone->update($validated);

        return redirect()->route('zones.index')
            ->with('success', 'Zona berhasil diperbarui!');
    }

    // DELETE: Menghapus zona
    public function destroy(Zone $zone)
    {
        $zone->delete();

        return redirect()->route('zones.index')
            ->with('success', 'Zona berhasil dihapus!');
    }
}
