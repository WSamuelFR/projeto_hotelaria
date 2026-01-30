<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HospedagemConsumo extends Model
{
    protected $table = 'hospedagem_consumo';
    protected $primaryKey = 'consumo_id';
    protected $fillable = ['hospedagem_id', 'hospede_id', 'produto_id', 'quantidade', 'preco_unitario_pago'];
}
