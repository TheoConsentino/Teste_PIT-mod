<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string'],
        ]);

        $login = $request->input('email');
        
        // Verificar se é email ou matrícula
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // É um email válido
            $status = Password::sendResetLink(['email' => $login]);
        } else {
            // É uma matrícula - buscar o usuário
            $user = \App\Models\User::where('matricula', $login)->first();
            
            if (!$user) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Usuário não encontrado.']);
            }
            
            if (empty($user->email)) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Este usuário não possui email cadastrado. Entre em contato com o administrador.']);
            }
            
            $status = Password::sendResetLink(['email' => $user->email]);
        }

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', 'Link de redefinição enviado!')
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => 'Erro ao enviar link de redefinição.']);
    }
}
