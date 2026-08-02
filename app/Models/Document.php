<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id', 
        'kategori', 
        'file_path'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
