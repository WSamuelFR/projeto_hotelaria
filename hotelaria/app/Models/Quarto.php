<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quarto extends Model
{
    protected $table = 'quarto';
    protected $primaryKey = 'quarto_id';
    protected $fillable = ['numero', 'room_type', 'room_status', 'clean_status', 'bed_quantity'];
}
