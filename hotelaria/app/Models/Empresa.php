<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $primaryKey = 'id_empresa';
    protected $fillable = ['endereco', 'cadastro', 'data_fundacao', 'telefone_comercial'];

    public function cadastroVinculado() {
        return $this->belongsTo(Cadastro::class, 'cadastro', 'cpf_cnpj');
    }
}
