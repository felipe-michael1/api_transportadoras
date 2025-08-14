<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RastreamentoController extends Controller
{
       // Mostrar formulário
    public function form()
    {
        return view('rastreamento.form');
    }

    // Buscar rastreamento via Frenet API
    public function buscar(Request $request)
    {
        $codigo = $request->query('codigo');

        if (!$codigo) {
            return redirect('/rastreamento')->with('error', 'Informe o código de rastreamento.');
        }

        $token = env('FRENET_TOKEN');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get("https://api.frenet.com.br/tracking/tracking?trackingNumber={$codigo}");

        if ($response->successful()) {
            $dados = $response->json();
            return view('rastreamento.resultado', compact('dados', 'codigo'));
        }

        return redirect('/rastreamento')->with('error', 'Não foi possível encontrar o rastreamento.');
    }

}
