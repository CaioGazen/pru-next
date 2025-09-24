<?php

namespace App\Models;

class Pigeon
{
    private static $data = [];

    public function __construct()
    {
        // Initialize with sample data if empty
        if (empty(self::$data)) {
            self::$data = [
                1 => [
                    'id' => 1,
                    'pigeon_name' => 'Clóvis',
                    'name' => 'João Silva',
                    'price' => 15.00,
                    'description' => 'A beautiful black pigeon with excellent flying capabilities.',
                    'image_path' => 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?w=400'
                ],
                2 => [
                    'id' => 2,
                    'pigeon_name' => 'Carlitos',
                    'name' => 'Maria Santos',
                    'price' => 42.00,
                    'description' => 'A grey pigeon with great racing potential.',
                    'image_path' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400'
                ],
                3 => [
                    'id' => 3,
                    'pigeon_name' => 'Cleitin',
                    'name' => 'Pedro Oliveira',
                    'price' => 38.00,
                    'description' => 'A brown pigeon perfect for beginners.',
                    'image_path' => 'https://images.unsplash.com/photo-1609838693086-3c3b8a17d8f8?w=400'
                ],
                4 => [
                    'id' => 4,
                    'pigeon_name' => 'Branca',
                    'name' => 'Ana Costa',
                    'price' => 25.00,
                    'description' => 'A pure white pigeon with gentle temperament.',
                    'image_path' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400'
                ],
                5 => [
                    'id' => 5,
                    'pigeon_name' => 'Sombra',
                    'name' => 'Carlos Mendes',
                    'price' => 55.00,
                    'description' => 'A dark pigeon with exceptional speed.',
                    'image_path' => 'https://images.unsplash.com/photo-1605460375648-278bcbd579a6?w=400'
                ]
            ];
        }
    }

    public function getAll(): array
    {
        return array_values(self::$data);
    }

    public function getById(int $id): array|false
    {
        return self::$data[$id] ?? false;
    }

    public function create(array $data): int
    {
        $allowedFields = ['pigeon_name', 'name', 'price', 'description', 'image_path'];
        $pigeonData = array_intersect_key($data, array_flip($allowedFields));
        
        // Convert price to decimal if it's provided
        if (isset($pigeonData['price'])) {
            $pigeonData['price'] = (float) $pigeonData['price'];
        }
        
        $id = max(array_keys(self::$data)) + 1;
        $pigeonData['id'] = $id;
        
        self::$data[$id] = $pigeonData;
        
        return $id;
    }

    public function update(int $id, array $data): bool
    {
        if (!isset(self::$data[$id])) {
            return false;
        }
        
        $allowedFields = ['pigeon_name', 'name', 'price', 'description', 'image_path'];
        $pigeonData = array_intersect_key($data, array_flip($allowedFields));
        
        // Convert price to decimal if it's provided
        if (isset($pigeonData['price'])) {
            $pigeonData['price'] = (float) $pigeonData['price'];
        }
        
        self::$data[$id] = array_merge(self::$data[$id], $pigeonData);
        
        return true;
    }

    public function delete(int $id): bool
    {
        if (isset(self::$data[$id])) {
            unset(self::$data[$id]);
            return true;
        }
        return false;
    }

    public function search(string $query): array
    {
        $results = [];
        $queryLower = strtolower($query);
        
        foreach (self::$data as $pigeon) {
            if (strpos(strtolower($pigeon['pigeon_name']), $queryLower) !== false ||
                strpos(strtolower($pigeon['name']), $queryLower) !== false ||
                strpos(strtolower($pigeon['description'] ?? ''), $queryLower) !== false) {
                $results[] = $pigeon;
            }
        }
        
        return $results;
    }
}