<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    protected $table = 'login';
    // O Laravel assume 'id' como PK, então não precisamos definir primaryKey aqui.
    protected $fillable = ['cadastro', 'empresa', 'senha'];

    protected $hidden = ['senha']; // Segurança: não exibe a senha em consultas
}
