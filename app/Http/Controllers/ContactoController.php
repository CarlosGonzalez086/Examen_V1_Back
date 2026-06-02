<?php

namespace App\Http\Controllers;

use App\DTOs\ContactoDTO;
use App\Interfaces\ContactoServiceInterface;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function __construct(
        private ContactoServiceInterface $service
    ) {}

    public function listar()
    {
        return response()->json(
            $this->service->listar()
        );
    }

    public function obtener(
        string $id
    ) {
        return response()->json(
            $this->service->obtener($id)
        );
    }

    public function crear(
        Request $request
    ) {
        $dto = new ContactoDTO(
            $request->nombre,
            $request->apellidos,
            $request->telefono,
            $request->correo
        );

        return response()->json(
            $this->service->crear($dto)
        );
    }

    public function actualizar(
        string $id,
        Request $request
    ) {
        $dto = new ContactoDTO(
            $request->nombre,
            $request->apellidos,
            $request->telefono,
            $request->correo
        );

        return response()->json(
            $this->service->actualizar(
                $id,
                $dto
            )
        );
    }

    public function eliminar(
        string $id
    ) {
        return response()->json(
            $this->service->eliminar($id)
        );
    }
}