<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
    protected $primaryKey = 'reserva_id';
    protected $fillable = ['cadastro', 'quarto', 'data_checkin', 'data_checkout', 'situacao'];

    public function cliente() {
        return $this->belongsTo(Cadastro::class, 'cadastro', 'cpf_cnpj');
    }
}
