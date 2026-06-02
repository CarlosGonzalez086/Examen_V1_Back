<?php

namespace App\Services;

use App\DTOs\ContactoDTO;
use App\Interfaces\ContactoRepositoryInterface;
use App\Interfaces\ContactoServiceInterface;
use App\Models\Respuesta;

class ContactoService implements ContactoServiceInterface
{
    public function __construct(
        private ContactoRepositoryInterface $repository
    ) {
        
    }

    public function listar(): Respuesta
    {
        return new Respuesta(
            "200",
            "Consulta exitosa",
            $this->repository->listar()
        );
    }

    public function obtener(
        string $id
    ): Respuesta
    {
        $contacto =
            $this->repository->obtenerPorId($id);

        if (!$contacto) {
            return new Respuesta(
                "404",
                "Contacto no encontrado"
            );
        }

        return new Respuesta(
            "200",
            "Consulta exitosa",
            $contacto
        );
    }

    public function crear(
        ContactoDTO $dto
    ): Respuesta
    {
        try {

            if (empty($dto->nombre)) {
                return new Respuesta(
                    "001",
                    "El nombre es requerido"
                );
            }

            if ($this->repository->existeCorreo($dto->correo)) {
                return new Respuesta(
                    "002",
                    "El correo ya existe"
                );
            }

            if ($this->repository->existeTelefono($dto->telefono)) {
                return new Respuesta(
                    "002",
                    "El teléfono ya existe"
                );
            }

            $contacto = $this->repository->crear([
                'nombre' => $dto->nombre,
                'apellidos' => $dto->apellidos,
                'telefono' => $dto->telefono,
                'correo' => $dto->correo,
                'activo' => true
            ]);

            if (!$contacto) {
                return new Respuesta(
                    "500",
                    "No fue posible guardar el contacto"
                );
            }

            return new Respuesta(
                "200",
                "Contacto creado correctamente",
                $contacto
            );

        } catch (\Exception $ex) {

            return new Respuesta(
                "999",
                "Ocurrió un error inesperado",
                $ex->getMessage()
            );
        }
    }

    public function actualizar(
        string $id,
        ContactoDTO $dto
    ): Respuesta
    {
        try {

            $contacto = $this->repository->obtenerPorId($id);

            if (!$contacto) {
                return new Respuesta(
                    "404",
                    "Contacto no encontrado"
                );
            }

            if (empty($dto->nombre)) {
                return new Respuesta(
                    "001",
                    "El nombre es requerido"
                );
            }

            if ($this->repository->existeCorreo($dto->correo) && $contacto->correo !== $dto->correo) {
                return new Respuesta(
                    "002",
                    "El correo ya existe"
                );
            }

            if ($this->repository->existeTelefono($dto->telefono) && $contacto->telefono !== $dto->telefono) {
                return new Respuesta(
                    "002",
                    "El teléfono ya existe"
                );
            }

            $resultado =
                $this->repository->actualizar(
                    $id,
                    [
                        'nombre' => $dto->nombre,
                        'apellidos' => $dto->apellidos,
                        'telefono' => $dto->telefono,
                        'correo' => $dto->correo
                    ]
                );

            if (!$resultado) {
                return new Respuesta(
                    "500",
                    "No fue posible actualizar el contacto"
                );
            }

            return new Respuesta(
                "200",
                "Contacto actualizado"
            );

        } catch (\Exception $ex) {

            return new Respuesta(
                "999",
                "Ocurrió un error inesperado",
                $ex->getMessage()
            );
        }
    }

    public function eliminar(
        string $id
    ): Respuesta
    {
        try {

            $contacto =
                $this->repository->obtenerPorId($id);

            if (!$contacto) {
                return new Respuesta(
                    "404",
                    "Contacto no encontrado"
                );
            }

            $resultado =
                $this->repository->eliminar($id);

            if (!$resultado) {
                return new Respuesta(
                    "500",
                    "No fue posible eliminar el contacto"
                );
            }

            return new Respuesta(
                "200",
                "Contacto eliminado correctamente"
            );

        } catch (\Exception $ex) {

            return new Respuesta(
                "999",
                "Ocurrió un error inesperado",
                $ex->getMessage()
            );
        }
    }
}