<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Keyword extends Model
{
    use HasFactory , Notifiable;
    protected $fillable = [
        'project_id',
        'keyword',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
