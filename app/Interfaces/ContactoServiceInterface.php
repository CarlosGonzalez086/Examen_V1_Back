<?php

namespace App\Interfaces;

use App\DTOs\ContactoDTO;
use App\Models\Respuesta;

interface ContactoServiceInterface
{
    public function listar(): Respuesta;

    public function obtener(string $id): Respuesta;

    public function crear(
        ContactoDTO $dto
    ): Respuesta;

    public function actualizar(
        string $id,
        ContactoDTO $dto
    ): Respuesta;

    public function eliminar(
        string $id
    ): Respuesta;
}