<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id', 
        'committee_id', 
        'nama_task', 
        'deskripsi', 
        'deadline', 
        'status'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function committee()
    {
        return $this->belongsTo(Committee::class);
    }
}
