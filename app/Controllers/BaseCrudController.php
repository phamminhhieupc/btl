<?php

namespace App\Controllers;

class BaseCrudController
{
    protected string $resource = 'resource';

    public function index(): void
    {
        $this->json([
            'message' => "List {$this->resource}",
        ]);
    }

    public function show(int $id = 0): void
    {
        $this->json([
            'message' => "Show {$this->resource}",
            'id' => $id,
        ]);
    }

    public function create(): void
    {
        $this->json([
            'message' => "Form create {$this->resource}",
        ]);
    }

    public function store(): void
    {
        $payload = $this->requestData();

        $this->json([
            'message' => "Create {$this->resource}",
            'data' => $payload,
        ], 201);
    }

    public function edit(int $id = 0): void
    {
        $this->json([
            'message' => "Form edit {$this->resource}",
            'id' => $id,
        ]);
    }

    public function update(int $id = 0): void
    {
        $payload = $this->requestData();

        $this->json([
            'message' => "Update {$this->resource}",
            'id' => $id,
            'data' => $payload,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $this->json([
            'message' => "Confirm delete {$this->resource}",
            'id' => $id,
        ]);
    }

    public function destroy(int $id = 0): void
    {
        $this->json([
            'message' => "Delete {$this->resource}",
            'id' => $id,
        ]);
    }

    protected function requestData(): array
    {
        $input = file_get_contents('php://input');
        $decoded = json_decode($input ?: '[]', true);

        if (is_array($decoded) && $decoded !== []) {
            return $decoded;
        }

        return $_POST ?: [];
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
