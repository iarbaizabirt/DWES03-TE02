<?php

declare(strict_types = 1);

namespace App\Core;

use App\Models\Ejercicio;

class DataHandler {
    private string $file;

    public function __construct() {
        $this->file = dirname(__DIR__, 2) . '/data/ejercicios.csv';
    }

    public function getAll(): array {
        if(!file_exists($this->file)) {
            return [];
        }
        $handle = fopen($this->file, 'r');
        if($handle === false) {
            return [];
        }
        $header = fgetcsv($handle);
        $ejercicios = [];
        while(($row = fgetcsv($handle)) != false) {
            if(count($row) === count($header)) {
                $data = array_combine($header, $row);
                $ejercicios[] = new Ejercicio(
                    (int) $data['id'],
                    $data['nombre'],
                    $data['grupo_muscular'],
                    $data['tipo'],
                    $data['material'],
                    $data['dificultad'],
                    $data['descripcion']
                );
            }
        }
        fclose($handle);
        return $ejercicios;
    }

    public function getById(int $id): ?Ejercicio {
        foreach($this->getAll() as $ejer) {
            if($ejer->id === $id) {
                return $ejer;
            }
        }
        return null;
    }

    public function create(array $data): Ejercicio {
        $ejercicios = $this->getAll();
        $ids = array_map(fn($ejer) => $ejer->id, $ejercicios);
        $id = empty($ids) ? 1 : max($ids) + 1;
        $ejer = new Ejercicio(
            $id,
            $data['nombre'],
            $data['grupo_muscular'],
            $data['tipo'],
            $data['material'],
            $data['dificultad'],
            $data['descripcion']
        );
        $ejercicios[] = $ejer;
        $this->saveAll($ejercicios);
        return $ejer;
    }

    public function update(int $id, array $data): ?Ejercicio {
        $ejercicios = $this->getAll();
        $actualizado = null;

        foreach($ejercicios as $key => $ejer) {
            if($ejer->id === $id) {
                $actualizado = new Ejercicio(
                    $id,
                    $data['nombre'],
                    $data['grupo_muscular'],
                    $data['tipo'],
                    $data['material'],
                    $data['dificultad'],
                    $data['descripcion']
                );
                $ejercicios[$key] = $actualizado;
                break;
            }
        }
        if($actualizado === null) {
            return null;
        }
        $this->saveAll($ejercicios);
        return $actualizado;
    }

    public function delete(int $id): bool {
        $ejercicios = $this->getAll();
        $filtrados = array_filter($ejercicios, fn($ejercicio) => $ejercicio->id !== $id);
        
        if(count($filtrados) === count($ejercicios)) {
            return false;
        }

        $this->saveAll(array_values($filtrados));
        return true;
    }

    private function saveAll(array $ejercicios): void {
        $handle = fopen($this->file, 'w');
        if($handle === false) {
            throw new \RuntimeException('No se pudo abrir el archivo CSV');
        }

        fputcsv($handle, [
            'id', 
            'nombre', 
            'grupo_muscular', 
            'tipo', 
            'material', 
            'dificultad', 
            'descripcion'
        ]);
        foreach($ejercicios as $ejer) {
            fputcsv($handle, [
                $ejer->id,
                $ejer->nombre,
                $ejer->grupo_muscular,
                $ejer->tipo,
                $ejer->material,
                $ejer->dificultad,
                $ejer->descripcion
            ]);
        }

        fclose($handle);
    }
}

?>