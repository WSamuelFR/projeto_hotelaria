<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HospedagemAcompanhante extends Model
{
    protected $table = 'hospedagem_acompanhantes';
    protected $primaryKey = 'acompanhantes_id';
    protected $fillable = ['hospedagem_id', 'cadastro_id'];
}
