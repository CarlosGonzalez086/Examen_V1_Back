<?php

namespace App\Interfaces;

interface ContactoRepositoryInterface
{
    public function listar();

    public function obtenerPorId(string $id);

    public function crear(array $data);

    public function actualizar(string $id, array $data);

    public function eliminar(string $id);

    public function existeTelefono(
        string $telefono,
        ?string $id = null
    );

    public function existeCorreo(
        string $correo,
        ?string $id = null
    );
}