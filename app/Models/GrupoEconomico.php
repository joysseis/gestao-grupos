<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrupoEconomico extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'grupo_economicos'; // ← ESTA LINHA É ESSENCIAL

    protected $fillable = ['nome'];

    public function bandeiras()
    {
        return $this->hasMany(Bandeira::class);
    }

    public function getTotalBandeirasAttribute()
    {
        return $this->bandeiras()->count();
    }
}
