<?php

declare(strict_types = 1);

namespace App\Core;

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
                $ejercicios[] = array_combine($header, $row);
            }
        }
        fclose($handle);
        return $ejercicios;
    }

    public function getById(int $id): ?array {
        foreach($this->getAll() as $ejercicios) {
            if((int) $ejercicios['id'] === $id) {
                return $ejercicios;
            }
        }
        return null;
    }

    public function create(array $data): array {
        $ejercicios = $this->getAll();
        $ids = array_map(fn($ejercicios) => (int) $ejercicios['id'], $ejercicios);
        $data['id'] = empty($ids) ? 1 : max($ids) + 1;
        $ejercicios[] = $data;
        $this->saveAll($ejercicios);
        return $data;
    }

    public function update(int $id, array $data): ?array {
        $ejercicios = $this->getAll();
        $actualizado = null;

        foreach($ejercicios as &$ejer) {
            if((int) $ejer['id'] === $id) {
                $data['id'] = $id;
                $ejer = $data;
                $actualizado = $ejer;
                break;
            }
        }

        unset($ejer);
        if($actualizado === null) {
            return null;
        }
        $this->saveAll($ejercicios);
        return $actualizado;
    }

    public function delete(int $id): bool {
        $ejercicios = $this->getAll();
        $filtrados = array_filter($ejercicios, fn($ejercicios) => (int) $ejercicios['id'] !== $id);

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

        fputcsv($handle, ['id', 'nombre', 'grupo_muscular', 'tipo', 'material', 'dificultad', 'descripcion']);
        foreach($ejercicios as $ejer) {
            fputcsv($handle, [$ejer['id'], $ejer['nombre'], $ejer['grupo_muscular'], $ejer['tipo'], $ejer['material'], $ejer['dificultad'], $ejer['descripcion']]);
        }

        fclose($handle);
    }
}

?>