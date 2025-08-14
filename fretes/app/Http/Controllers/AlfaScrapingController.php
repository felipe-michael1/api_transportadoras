<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

class AlfaScrapingController extends Controller
{
    public function form()
    {
        return view('rastreamento/formalfa');
    }

    public function buscar(Request $request)
    {
        $cpfcnpj = $request->input('cnpj');
        $nota = $request->input('nota');
        $tipo = $request->input('tipo'); // 1 = remetente, 2 = destinatário

        try {
            $client = HttpClient::create();
            $response = $client->request('GET', 'https://arearestrita.alfatransportes.com.br/rastreio/transbordo-site/', [
                'query' => [
                    'cnpj' => $cpfcnpj,
                    'nota' => $nota,
                    'tipo' => $tipo,
                ],
            ]);

            $html = $response->getContent();
            $crawler = new Crawler($html);

            // Pega o título (exemplo)
            $titulo = $crawler->filter('h1')->count() ? $crawler->filter('h1')->first()->text() : 'Nenhum título encontrado';

            // Seleciona a tabela de transbordo (ajuste a classe se necessário)
            $linhas = $crawler->filter('table.table-sm tbody tr')->each(function (Crawler $tr) {
                $cols = $tr->filter('td')->each(function (Crawler $td) {
                    return trim($td->text());
                });
                // cols[0] = Transbordo, cols[1] = Data, cols[2] = Hora
                return [
                    'evento' => $cols[0] ?? '',
                    'data' => $cols[1] ?? '',
                    'hora' => $cols[2] ?? '',
                ];
            });

            return view('rastreamento.resultadoalfa', compact('titulo', 'linhas'));

        } catch (\Exception $e) {
            return back()->withErrors(['erro' => 'Erro ao consultar rastreio: ' . $e->getMessage()]);
        }
    }

}
