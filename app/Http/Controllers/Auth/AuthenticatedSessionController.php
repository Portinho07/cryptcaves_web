<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\UserToken;
use Carbon\Carbon;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function login_token(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = $request->user();


            if ($user->validado != "S") {
                return response()->json([
                    "message" => "Usuário não validado, login não permitido."
                ], 403);

            } else {
                UserToken::where("user_id", $user->id)->delete();
                $usertoken = new UserToken();
                $usertoken->user_id = $user->id;
                $usertoken->token = md5($request->password . $request->email . Carbon::now());
                $usertoken->valido_ate = Carbon::now()->addDays(7);
                $usertoken->save();

                return response()->json([
                    'message' => 'Login realizado com sucesso.',
                    'erro' => 'n',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'token' => $usertoken->token,

                    ],
                ], 200);

            }
        }

        return response()->json([
            'message' => 'E-mail ou senha incorretos.',
            'erro' => 's'
        ], 401);

    }


}
