<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ApiResponse;
use App\Core\DataHandler;
use App\Models\Ejercicio;

class EjercicioController {
    private DataHandler $dataHandler;

    public function __construct() {
        $this->dataHandler = new DataHandler();
    }

    public function index(): void {
        $ejercicios = $this->dataHandler->getAll();
        $data = array_map(
            fn(Ejercicio $ejercicio) => $ejercicio->toArray(),
            $ejercicios
        );
        ApiResponse::send(200, 'success', 'Ejercicios obtenidos correctamente', $data);
    }

    public function show(string $id): void {
        $ejercicio = $this->dataHandler->getById((int) $id);

        if ($ejercicio === null) {
            ApiResponse::send(404, 'error', 'Ejercicio no encontrado');
        }

        ApiResponse::send( 200, 'success', 'Ejercicio obtenido correctamente', $ejercicio->toArray());
    }

    public function store(): void {
        $data = $this->getRequestData();

        if (!$this->validateData($data)) {
            ApiResponse::send(400, 'error', 'Datos incompletos o no válidos');
        }

        $ejercicio = $this->dataHandler->create($data);
        ApiResponse::send( 201, 'success', 'Ejercicio creado correctamente', $ejercicio->toArray());
    }

    public function update(string $id): void {
        $data = $this->getRequestData();

        if (!$this->validateData($data)) {
            ApiResponse::send(400, 'error', 'Datos incompletos o no válidos');
        }

        $ejercicio = $this->dataHandler->update((int) $id, $data);

        if ($ejercicio === null) {
            ApiResponse::send(404, 'error', 'Ejercicio no encontrado');
        }

        ApiResponse::send(200, 'success', 'Ejercicio actualizado correctamente', $ejercicio->toArray());
    }

    public function destroy(string $id): void {
        $eliminado = $this->dataHandler->delete((int) $id);

        if (!$eliminado) {
            ApiResponse::send(404, 'error', 'Ejercicio no encontrado');
        }

        http_response_code(204);
        exit;
    }

    private function getRequestData(): array {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    private function validateData(array $data): bool {
        $campos = ['nombre', 'grupo_muscular', 'tipo', 'material', 'dificultad', 'descripcion'];

        foreach ($campos as $campo) {
            if (!isset($data[$campo]) || !is_string($data[$campo]) || trim($data[$campo]) === '') {
                return false;
            }
        }

        return in_array($data['tipo'], ['Fuerza', 'Cardio', 'Movilidad'], true);
    }
}

?>