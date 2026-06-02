<?php

namespace App\Repositories;

use App\Interfaces\ContactoRepositoryInterface;
use App\Models\Contacto;

class ContactoRepository implements ContactoRepositoryInterface
{
    public function listar()
    {
        return Contacto::where(
            'activo',
            true
        )->get();
    }

    public function obtenerPorId(string $id)
    {
        return Contacto::find($id);
    }

    public function crear(array $data)
    {
        return Contacto::create($data);
    }

    public function actualizar(
        string $id,
        array $data
    ) {
        $contacto = Contacto::find($id);

        if (!$contacto) {
            return false;
        }

        return $contacto->update($data);
    }

    public function eliminar(string $id)
    {
        $contacto = Contacto::find($id);

        if (!$contacto) {
            return false;
        }

        $contacto->activo = false;

        return $contacto->save();
    }

    public function existeTelefono(
        string $telefono,
        ?string $id = null
    ) {
        $query = Contacto::where(
            'telefono',
            $telefono
        )->where(
            'activo',
            true
        );

        if ($id) {
            $query->where('_id', '!=', $id);
        }

        return $query->exists();
    }

    public function existeCorreo(
        string $correo,
        ?string $id = null
    ) {
        $query = Contacto::where(
            'correo',
            $correo
        )->where(
            'activo',
            true
        );

        if ($id) {
            $query->where('_id', '!=', $id);
        }

        return $query->exists();
    }
}