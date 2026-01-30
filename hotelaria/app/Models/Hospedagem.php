<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospedagem extends Model
{
    protected $table = 'hospedagem';
    protected $primaryKey = 'hospedagem_id';
    protected $fillable = ['reserva', 'hospedes', 'quarto', 'data_checkin', 'data_checkout', 'total', 'observacoes', 'situacao', 'usuario_responsavel'];

    public function acompanhantes() {
        return $this->belongsToMany(Cadastro::class, 'hospedagem_acompanhantes', 'hospedagem_id', 'cadastro_id');
    }
}
