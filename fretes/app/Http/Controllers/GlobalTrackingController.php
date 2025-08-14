<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GlobalTrackingController extends Controller
{
    // Exibir formulário
    public function form()
    {
        return view('rastreamento.form');
    }

    // Fazer requisição à API do AfterShip
    public function rastrear(Request $request)
    {
        $codigo = $request->query('codigo');
        $token = env('AFTERSHIP_TOKEN');

        if (!$codigo) {
            return redirect('/rastreamento')->with('error', 'Informe o código de rastreamento.');
        }

        $response = Http::withHeaders([
            'aftership-api-key' => $token,
            'Content-Type' => 'application/json'
        ])->get("https://api.aftership.com/v4/trackings/$codigo");

        if ($response->successful()) {
            $dados = $response->json();
            return view('rastreamento.resultado', [
                'dados' => $dados['data']['tracking'] ?? [],
                'codigo' => $codigo
            ]);
        }

        return redirect('/rastreamento')->with('error', 'Não foi possível rastrear esse código.');
    }
}
