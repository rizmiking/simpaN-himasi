<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Activity;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::with('activity')->latest()->get();
        return view('document.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activities = Activity::all();
        return view('document.create', compact('activities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'kategori'    => 'required|in:Proposal,TOR,RAB,Rundown,Surat,LPJ',
            'file_dokumen'=> 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120', // Maksimal 5MB
        ]);

        // Proses Upload File
        $filePath = $request->file('file_dokumen')->store('documents', 'public');

        Document::create([
            'activity_id' => $request->activity_id,
            'kategori'    => $request->kategori,
            'file_path'   => $filePath,
        ]);

        return redirect()->route('document.index')->with('success', 'Dokumen berhasil diunggah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Hapus data dari database
        $document->delete();

        return redirect()->route('document.index')->with('success', 'Dokumen berhasil dihapus!');
    }
}
