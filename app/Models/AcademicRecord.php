<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicRecord extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'curso', 'modulo', 'mencao_geral', 'total_faltas', 'status_matricula'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}