<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula_id',
        'fecha',
        'asistio',
        'observaciones'
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }
}
