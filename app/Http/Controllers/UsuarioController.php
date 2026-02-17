<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if(Auth::attempt($credentials)) {
            $user = Auth::user();
            $data_session = [
                'status' => true,
                'nombre' => $user->nombre,
                'email' => $user->email,
            ];
            Session::put('data_session', $data_session);
            return redirect()->intended('/productos');
        }

        return back()->withErrors(['login' => 'Correo electrónico o contraseña incorrectos'])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/');
    }
}
