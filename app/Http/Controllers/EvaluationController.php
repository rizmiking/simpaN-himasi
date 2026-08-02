<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Activity;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $evaluations = Evaluation::with('activity')->latest()->get();
        return view('evaluation.index', compact('evaluations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activities = Activity::all();
        return view('evaluation.create', compact('activities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'kendala'     => 'required|string',
            'solusi'      => 'required|string',
            'evaluasi'    => 'required|string',
            'saran'       => 'nullable|string',
        ]);

        Evaluation::create($validated);
        return redirect()->route('evaluation.index')->with('success', 'Catatan evaluasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evaluation $evaluation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evaluation $evaluation)
    {
        $activities = Activity::all();
        return view('evaluation.edit', compact('evaluation', 'activities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'kendala'     => 'required|string',
            'solusi'      => 'required|string',
            'evaluasi'    => 'required|string',
            'saran'       => 'nullable|string',
        ]);

        $evaluation->update($validated);
        return redirect()->route('evaluation.index')->with('success', 'Catatan evaluasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();
        return redirect()->route('evaluation.index')->with('success', 'Catatan evaluasi berhasil dihapus!');
    }
}
