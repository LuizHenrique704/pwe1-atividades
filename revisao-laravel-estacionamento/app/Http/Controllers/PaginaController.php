<?php

declare(strict_types=1);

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
            $request->validate(['mensagem' => 'required|min:10']);

            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}