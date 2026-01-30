<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cadastro extends Model
{
    protected $table = 'cadastro';
    protected $primaryKey = 'cadastro_id';

    protected $fillable = [
        'endereco', 'email', 'phone', 'full_name', 
        'cpf_cnpj', 'rg', 'birth_date', 'gender', 'ethnicity'
    ];

    // RELACIONAMENTO: Um cadastro TEM um endereço
    public function enderecoVinculado()
    {
        return $this->belongsTo(Endereco::class, 'endereco', 'endereco_id');
    }
}
