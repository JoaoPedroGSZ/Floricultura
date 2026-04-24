<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flor extends Model
{
    use HasFactory;
    protected $table = 'flores';
    protected $fillable = [
        'nome',
        'descricao',
        'cor',
        'fornecedor',
        'categoria',
        'quantidade',
        'estoque_minimo',
    ];
}
