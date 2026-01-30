<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SistemaLog extends Model
{
    protected $table = 'sistema_logs';
    protected $primaryKey = 'log_id';
    protected $fillable = ['cadastro_id', 'acao', 'detalhes', 'ip_origem'];
}
