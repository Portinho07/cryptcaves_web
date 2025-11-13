<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;



class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function register_api(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'email' => ['required'],
            'password' => ['required'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'validado'=>'S',
            'codigo'=>str(rand(1000, max:9999))
            
        ]);

        Mail::mailer("mailtrap-sdk")->to($user->email)->send(new WelcomeMail($user)); 

    
        #Auth::login($user);

        return response()->json([
        "message" => "Sucesso",
        "user" => $user
    ]
    
);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Usuário atualizado com sucesso!',
            'user'    => $user
        ]);
    }
    
    public function verifica_email(Request $request, $id)
{
    $request->validate([
        'codigo' => 'required'
    ]);

    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Usuário não encontrado.'
        ], 404);
    }

    if ($user->codigo != $request->codigo) {
        return response()->json([
            'status' => 'error',
            'message' => 'Código de verificação incorreto.'
        ], 400);
    }

    $user->validado = 'S';
    $user->save();

    return response()->json([
        'message' => 'Verificação finalizada com sucesso!'
    ], 200);
}

public function showVerificationForm($id)
{
    $user = \App\Models\User::find($id);
    if (!$user) {
        return redirect()->back()->with('error', 'Usuário não encontrado.');
    }

    return view('confirma_email', compact('user')); // <-- aqui passa $user
}

public function show($id)
{
    $user = \App\Models\User::find($id);

    if (!$user) {
        return response()->json([
            'error' => 'Usuário não encontrado.'
        ], 404);
    }

    // Retorna os dados do usuário em JSON
    return response()->json($user);
}

public function destroy($id)
{
    $user = \App\Models\User::find($id);

    if (!$user) {
        return response()->json([
            'error' => 'Usuário não encontrado.'
        ], 404);
    }

    $user->delete();

    return response()->json([
        'message' => 'Usuário deletado com sucesso!'
    ]);
}
}
