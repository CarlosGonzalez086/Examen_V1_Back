<?php

namespace App\Models;

class Respuesta
{
    public function __construct(
        public string $codigo,
        public string $mensaje,
        public mixed $respuesta = null
    ) {}
}