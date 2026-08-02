<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'nama_kegiatan',
        'tema',
        'jenis_kegiatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'deskripsi',
        'status'
    ];

    // Persiapan relasi ke tabel lain (bisa dibiarkan dulu untuk modul selanjutnya)
    public function committees()
    {
        return $this->hasMany(Committee::class);
    }
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    // Tambahkan accessor ini di dalam class Activity
    public function getProgressPercentageAttribute()
    {
        $totalTasks = $this->tasks()->count();
        if ($totalTasks === 0) {
            return 0; // Jika belum ada tugas, progres 0%
        }

        $completedTasks = $this->tasks()->where('status', 'Done')->count();

        // (Jumlah tugas selesai / total tugas) * 100
        return round(($completedTasks / $totalTasks) * 100, 2);
    }

}
