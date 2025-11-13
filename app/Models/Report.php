<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'cep',
        'logradouro',
        'complemento',
        'bairro',
        'localidade',
        'referencia',
        'latitude',
        'longitude',
        'imagem',
        'status',
        'user_id',
        'urgente',
        'apoios',
        'usuarios_apoiaram'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'usuarios_apoiaram' => 'array',
        'urgente' => 'boolean',
    ];

}
