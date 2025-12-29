<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'action',
        'read',
    ];

    public function user()
    {
        return $this->belongsTo(User::class); // una actividad pertenece a un usuario
    }
}
