<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // Ambil semua data kegiatan, urutkan dari yang terbaru
        $activities = Activity::latest()->get();

        // Lempar data ke view
        return view('activity.index', compact('activities'));
    }

    public function create()
    {
        // Tampilkan halaman form tambah kegiatan
        return view('activity.create');
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */

    // Fungsi untuk menyimpan data baru ke database (Create)
    public function store(Request $request)
    {
        // 1. Validasi inputan dari form
       $validated = $request->validate([
            'nama_kegiatan'   => 'required|string|max:255',
            'tema'            => 'required|string|max:255',
            'jenis_kegiatan'  => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi'          => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:Perencanaan,Persiapan,Pelaksanaan,Evaluasi,Selesai'
        ]);

        // 2. Simpan ke database
        Activity::create($validated);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('activity.index')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Activity $activity)
    {
        

    }

    /**
     * Show the form for editing the specified resource.
     */

    // Fungsi untuk menampilkan form edit data
    public function edit(Activity $activity)
    {
        return view('activity.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */

    // Fungsi untuk menyimpan perubahan data ke database (Update)
    public function update(Request $request, Activity $activity)
    {
        // 1. Validasi inputan dari form
        $validated = $request->validate([
            'nama_kegiatan'   => 'required|string|max:255',
            'tema'            => 'required|string|max:255',
            'jenis_kegiatan'  => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi'          => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:Perencanaan,Persiapan,Pelaksanaan,Evaluasi,Selesai'
        ]);

        // 2. Update data di database
        $activity->update($validated);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('activity.index')->with('success', 'Kegiatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    //fungsi untuk menghapus data(delete)
    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('activity.index')->with('success', 'Kegiatan berhasil dihapus!');
    
    }
}
