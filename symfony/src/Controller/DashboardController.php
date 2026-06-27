<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    private string $file = __DIR__ . '/../../var/data.json';

    private function readData(): array
    {
        if (!file_exists($this->file)) {
            return [];
        }

        return json_decode(file_get_contents($this->file), true);
    }

    private function writeData(array $data): void
    {
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    #[Route('/api/dashboard', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json($this->readData());
    }

    #[Route('/api/dashboard/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        foreach ($this->readData() as $item) {
            if ($item['id'] === $id) {
                return $this->json($item);
            }
        }

        return $this->json(['message' => 'Not found'], 404);
    }

    #[Route('/api/dashboard', methods: ['POST'])]
    public function store(Request $request): JsonResponse
    {
        $data = $this->readData();

        $payload = json_decode($request->getContent(), true);

        $new = [
            'id' => count($data) + 1,
            'title' => $payload['title'] ?? null,
            'type' => $payload['type'] ?? null,
            'value' => $payload['value'] ?? null,
            'description' => $payload['description'] ?? null,
        ];

        $data[] = $new;

        $this->writeData($data);

        return $this->json($new, 201);
    }

    #[Route('/api/dashboard/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $data = $this->readData();

        $payload = json_decode($request->getContent(), true);

        foreach ($data as &$item) {
            if ($item['id'] === $id) {

                $item['title'] = $payload['title'] ?? $item['title'];
                $item['type'] = $payload['type'] ?? $item['type'];
                $item['value'] = $payload['value'] ?? $item['value'];
                $item['description'] = $payload['description'] ?? $item['description'];

                $this->writeData($data);

                return $this->json($item);
            }
        }

        return $this->json(['message' => 'Not found'], 404);
    }

    #[Route('/api/dashboard/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $data = $this->readData();

        foreach ($data as $key => $item) {
            if ($item['id'] === $id) {
                unset($data[$key]);
                $this->writeData(array_values($data));

                return $this->json(['message' => 'Deleted']);
            }
        }

        return $this->json(['message' => 'Not found'], 404);
    }
}
