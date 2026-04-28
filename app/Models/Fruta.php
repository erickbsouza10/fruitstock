<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fruta extends Model
{
    protected $table = 'frutas';

    protected $fillable = [
        'nome',
        'codigo',
        'descricao',
        'preco',
        'promocao',
        'estoque',
        'ativo',
        'promocaoTrue',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'promocao' => 'decimal:2',
        'ativo' => 'boolean',
        'promocaoTrue' => 'boolean',
    ];
}