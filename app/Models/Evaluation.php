<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id', 
        'kendala', 
        'solusi', 
        'evaluasi', 
        'saran'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
