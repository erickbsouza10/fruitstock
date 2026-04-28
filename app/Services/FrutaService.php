<?php

namespace App\Services;

use App\Models\Fruta;

class FrutaService
{
    public function listar()
    {
        return Fruta::all();
    }

    public function BuscarPorId($id)
    {
        return Fruta::findOrFail($id);
    }

    public function criar(array $data)
    {
        return Fruta::create($data);
    }

    public function atualizar($id, array $data)
    {
        $fruta = Fruta::findOrFail($id);
        $fruta->update($data);

        return $fruta;

    }

    public function deletarById($id)
    {
        return Fruta::findOrFail($id)->delete();
    }
}
