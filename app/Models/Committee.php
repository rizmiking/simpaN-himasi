<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id', 
        'nama', 
        'nim', 
        'divisi', 
        'jabatan', 
        'no_hp'
    ];

    // Relasi balik ke Activity
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
