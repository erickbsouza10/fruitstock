<?php

namespace App\Http\Controllers;

use App\Services\FrutaService;
use Illuminate\Http\Request;

class FrutasController extends Controller
{
    public function __construct(
        protected FrutaService $service
    ) {}

    public function index()
    {
        return response()->json($this->service->listar());
    }

    public function show($id)
    {
        return response()->json($this->service->BuscarPorId($id));
    }

    public function store(Request $request)
    {
        return response()->json(
            $this->service->criar($request->all()),
            201
        );
    }

    public function update(Request $request, $id)
    {
        return response()->json(
            $this->service->atualizar($id, $request->all())
        );
    }

    public function destroy($id)
    {
        $this->service->deletarById($id);

        return response()->json(['message' => 'Removido']);
    }
}