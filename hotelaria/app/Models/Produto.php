<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produto';
    protected $primaryKey = 'produto_id';
    protected $fillable = ['nome', 'preco_venda', 'estoque_atual'];
}
