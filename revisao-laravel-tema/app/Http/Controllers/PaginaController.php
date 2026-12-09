<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'sistema' => 'Estacionamento do Campus',
            'tema' => '08 — Estacionamento',
        ]);
    }

    public function contato(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'mensagem' => 'required|min:10',
            ], [
                'mensagem.required' => 'Preencha a mensagem.',
                'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
            ]);

            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}
