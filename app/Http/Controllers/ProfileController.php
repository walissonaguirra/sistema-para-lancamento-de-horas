<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controlador para edição do perfil do usuário autenticado.
 *
 * Permite alterar nome, e-mail e (opcionalmente) a senha.
 * Alteração de senha exige confirmação da senha atual.
 */
class ProfileController extends Controller
{
    /**
     * Define o middleware de autenticação para todas as rotas.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Exibe o formulário de edição do perfil do usuário logado.
     */
    public function edit(): View
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    /**
     * Atualiza os dados do usuário logado.
     *
     * Quando o campo `password` for preenchido, a `current_password`
     * é obrigatória para validar a alteração.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $message = 'Perfil atualizado com sucesso.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => $message,
                'redirect' => route('profile.edit'),
            ]);
        }

        return redirect()->route('profile.edit')->with('status', $message);
    }
}
