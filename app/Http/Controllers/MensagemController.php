<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mensagem;
    use Barryvdh\DomPDF\Facade\Pdf;

class MensagemController extends Controller
{
    public function salvar_mensagem (Request $request){
        $request ->validate ([
            'mensagem'=>'required',
            'token'=>'required'
        ]);

        $mensagem = new Mensagem ();

        $mensagem ->mensagem = $request->mensagem;
        $mensagem ->token = $request->token;
        $mensagem->save();

        return response ()->json ([
            'mensagem'=> $mensagem, 
        ], 200);
    }

        public function volta_mensagem(Request $request)
    {
{
    // Pega todas as mensagens mais recentes primeiro
    $mensagens = Mensagem::where('token',$request->token)->get()->all();


   

    return response()->json($mensagens); // retorna um array de mensagens
}

}









    public function vem_pdf (Request $request) {
        $data = [];
        $data['mensagem'] = Mensagem::get()->all() ;
        
    $pdf = Pdf::loadView('primeiropdf', $data);
    return $pdf->download('invoice.pdf');


    }


    

}
  