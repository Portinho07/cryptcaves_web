<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{
    protected $fillable = [
        'id',
        'token',
        'mensagem',
    ];

    protected $table = "mensagem";
}
