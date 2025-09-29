<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RastreamentoApiController extends Controller
{
   /* protected $transportadora;

    public function __construct($transportadora) {
        
        $transportadora = $this->transportadora;
    }*/

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // listagem de transportadoras
        $array_transportadoras = array(
            [
                'nome' => 'alfa transportes',
                'id' => 1,
                'cidade' => 'pato branco',
                'estado' => 'pr'
            ],
            [
                'nome' => 'rodonaves',
                'id' => 2,
                'cidade' => 'Lajeado do sul',
                'estado' => 'rs'
            ],
            [
                'nome' => 'reunidas',
                'id' => 3,
                'cidade' => 'caçador',
                'estado' => 'sc'
            ]
        );

        // array transportadoras, retorna a view de todas as transportadoras cadastradas
        return view(('rastreamento/transportadoras'), [
            'array_transportadoras' => $array_transportadoras
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // retorna via sw as informações do pedido
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // editar a transportadora
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // update transportadora
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // delete, destroy um item já existente
    }
}
