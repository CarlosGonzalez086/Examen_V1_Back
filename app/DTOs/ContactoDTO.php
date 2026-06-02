<?php

namespace App\DTOs;

class ContactoDTO
{
    public function __construct(
        public ?string $nombre,
        public ?string $apellidos,
        public ?string $telefono,
        public ?string $correo
    ) {}
}