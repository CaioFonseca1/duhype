<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('usuario')) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
            'redirect' => ['nullable', 'string'],
        ]);

        $email = strtolower($data['email']);
        $senha = $data['senha'];

        $user = User::where('email', $email)->first();

        /*
        |--------------------------------------------------------------------------
        | Login Admin
        |--------------------------------------------------------------------------
        | O admin continua exigindo senha correta.
        */
        if ($user && $user->is_admin) {
            if (!Hash::check($senha, $user->senha_hash)) {
                return back()
                    ->withInput(['email' => $request->email])
                    ->with('error', 'Senha de administrador inválida.');
            }

            session()->regenerate();

            session([
                'usuario' => [
                    'id' => $user->id,
                    'nome' => $user->nome,
                    'email' => $user->email,
                    'is_admin' => true,
                ],
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Login de administrador realizado com sucesso.');
        }

        /*
        |--------------------------------------------------------------------------
        | Login Cliente
        |--------------------------------------------------------------------------
        | Qualquer e-mail e qualquer senha entram como cliente comum.
        | Caso o e-mail não exista, o sistema cria automaticamente.
        */
        if (!$user) {
            $user = User::create([
                'nome' => explode('@', $email)[0],
                'email' => $email,
                'senha_hash' => Hash::make($senha),
                'is_admin' => false,
            ]);
        }

        session()->regenerate();

        session([
            'usuario' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'is_admin' => false,
            ],
        ]);

        $redirect = $request->input('redirect');

        if ($redirect && str_starts_with($redirect, url('/'))) {
            return redirect()->to($redirect)
                ->with('success', 'Login realizado com sucesso.');
        }

        return redirect()->route('home')
            ->with('success', 'Login realizado com sucesso.');
    }

    public function showRegister()
    {
        if (session()->has('usuario')) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')],
            'senha' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'nome' => $data['nome'],
            'email' => strtolower($data['email']),
            'senha_hash' => Hash::make($data['senha']),
            'is_admin' => false,
        ]);

        session()->regenerate();

        session([
            'usuario' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'is_admin' => false,
            ],
        ]);

        return redirect()->route('home')
            ->with('success', 'Conta criada com sucesso.');
    }

    public function logout(Request $request)
    {
        session()->forget(['usuario', 'cart']);
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Você saiu da conta.');
    }
}