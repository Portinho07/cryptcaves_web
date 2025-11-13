<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = "perfil";
    protected $fillable = [
        "nome",
        "sobrenome",
        "telefone",
        "cpf",
        "estado_civil",
        "email",
        "pais",
        "regiao",
    ];
}
