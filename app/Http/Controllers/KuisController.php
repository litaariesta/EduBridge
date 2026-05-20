<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kuis = Kuis::latest()->paginate(10);

        return view('kuis.index', compact('kuis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kuis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jenis' => 'required|string|max:50',
            'durasi' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Kuis::create($validated);

        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kuis $kuis)
    {
        return view('kuis.show', compact('kuis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kuis $kuis)
    {
        return view('kuis.edit', compact('kuis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kuis $kuis)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jenis' => 'required|string|max:50',
            'durasi' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $kuis->update($validated);

        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kuis $kuis)
    {
        $kuis->delete();

        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil dihapus.');
    }
}
