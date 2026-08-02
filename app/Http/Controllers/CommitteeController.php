<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Activity;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data panitia beserta data kegiatannya (Eager Loading)
        $committees = Committee::with('activity')->latest()->get();
        return view('committee.index', compact('committees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data kegiatan untuk pilihan di form
        $activities = Activity::all();
        return view('committee.create', compact('activities'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'divisi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
        ]);

        Committee::create($validated);
        return redirect()->route('committee.index')->with('success', 'Data Panitia berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Committee $committee)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Committee $committee)
    {
        $activities = Activity::all();
        return view('committee.edit', compact('committee', 'activities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Committee $committee)
    {
        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'divisi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
        ]);

        $committee->update($validated);
        return redirect()->route('committee.index')->with('success', 'Data Panitia berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Committee $committee)
    {
        $committee->delete();
        return redirect()->route('committee.index')->with('success', 'Data Panitia berhasil dihapus!');
    
    }
}
