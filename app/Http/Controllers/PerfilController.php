<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function salvar_perfil(Request $request)
    {

        $request->validate([
            'nome' => 'required',
            'sobrenome' => 'required',
            'telefone' => 'required',
            'cpf' => 'required',
            'estado_civil' => 'required',
            'email' => 'required',
            'pais' => 'required',
            'regiao' => 'required',
        ]);

        $perfil = new Perfil();

        $perfil->nome = $request->nome;
        $perfil->sobrenome = $request->sobrenome;
        $perfil->telefone = $request->telefone;
        $perfil->cpf = $request->cpf;
        $perfil->estado_civil = $request->estado_civil;
        $perfil->email = $request->email;
        $perfil->pais = $request->pais;
        $perfil->regiao = $request->regiao;
        $perfil->save();

        return response()->json([
            'mensagem' => $perfil,
        ], 200);
    }

    public function update_perfil(Request $request, $id)
    {
        // Busca o perfil pelo ID
        $perfil = Perfil::findOrFail($id);

        // Validação dos campos
        $request->validate([
            'nome' => 'required',
            'sobrenome' => 'required',
            'telefone' => 'required',
            'cpf' => 'required',
            'estado_civil' => 'required',
            'email' => 'required',
            'pais' => 'required',
            'regiao' => 'required',
        ]);

        // Atualiza os dados
        $perfil->nome = $request->nome;
        $perfil->sobrenome = $request->sobrenome;
        $perfil->telefone = $request->telefone;
        $perfil->cpf = $request->cpf;
        $perfil->estado_civil = $request->estado_civil;
        $perfil->email = $request->email;
        $perfil->pais = $request->pais;
        $perfil->regiao = $request->regiao;

        // Salva as alterações
        $perfil->save();

        // Retorna resposta JSON
        return response()->json([
            'mensagem' => 'Perfil atualizado com sucesso!',
            'perfil' => $perfil
        ], 200);
    }

}
