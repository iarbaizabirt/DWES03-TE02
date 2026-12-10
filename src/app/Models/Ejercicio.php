<?php

declare(strict_types = 1);

namespace App\Models;

class Ejercicio {
    public function __construct(
        public int $id,
        public string $nombre,
        public string $grupo_muscular,
        public string $tipo,
        public string $material,
        public string $dificultad,
        public string $descripcion
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'grupo_muscular' => $this->grupo_muscular,
            'tipo' => $this->tipo,
            'material' => $this->material,
            'dificultad' => $this->dificultad,
            'descripcion' => $this->descripcion
        ];
    }
}

?>