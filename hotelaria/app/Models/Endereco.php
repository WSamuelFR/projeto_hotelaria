<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    // Como seu nome de tabela não é o padrão (enderecos), precisamos avisar:
    protected $table = 'endereco';
    protected $primaryKey = 'endereco_id';

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'tipo_endereco', 'current_country', 'state', 'city', 
        'neighborhood', 'street', 'address_number', 'cep'
    ];
}
