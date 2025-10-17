<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bandeira extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nome',
        'grupo_economico_id'
    ];

    public function grupoEconomico()
    {
        return $this->belongsTo(GrupoEconomico::class);
    }

    public function unidades()
    {
        return $this->hasMany(Unidade::class);
    }

    public function getGrupoEconomicoNomeAttribute()
    {
        return $this->grupoEconomico->nome ?? 'N/A';
    }

    public function getTotalUnidadesAttribute()
    {
        return $this->unidades()->count();
    }
}
