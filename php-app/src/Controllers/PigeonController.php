<?php

namespace App\Controllers;

use App\Models\Pigeon;

class PigeonController extends BaseController
{
    private $pigeonModel;

    public function __construct()
    {
        $this->pigeonModel = new Pigeon();
    }

    public function index(): void
    {
        $pigeons = $this->pigeonModel->getAll();
        $this->renderJson($pigeons);
    }

    public function show(int $id): void
    {
        $pigeon = $this->pigeonModel->getById($id);
        
        if (!$pigeon) {
            $this->renderJson(['error' => 'Pigeon not found'], 404);
            return;
        }
        
        $this->renderJson($pigeon);
    }

    public function create(): void
    {
        $data = $this->getRequestData();
        
        $rules = [
            'pigeon_name' => ['required' => true, 'min' => 1, 'max' => 255],
            'name' => ['required' => true, 'min' => 1, 'max' => 255],
            'price' => ['required' => true, 'numeric' => true],
            'description' => ['max' => 1000],
            'image_path' => ['max' => 255]
        ];
        
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->renderJson(['errors' => $errors], 400);
            return;
        }
        
        try {
            $id = $this->pigeonModel->create($data);
            $pigeon = $this->pigeonModel->getById($id);
            $this->renderJson($pigeon, 201);
        } catch (\Exception $e) {
            $this->renderJson(['error' => 'Failed to create pigeon'], 500);
        }
    }

    public function update(int $id): void
    {
        $pigeon = $this->pigeonModel->getById($id);
        
        if (!$pigeon) {
            $this->renderJson(['error' => 'Pigeon not found'], 404);
            return;
        }
        
        $data = $this->getRequestData();
        
        $rules = [
            'pigeon_name' => ['min' => 1, 'max' => 255],
            'name' => ['min' => 1, 'max' => 255],
            'price' => ['numeric' => true],
            'description' => ['max' => 1000],
            'image_path' => ['max' => 255]
        ];
        
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->renderJson(['errors' => $errors], 400);
            return;
        }
        
        try {
            $this->pigeonModel->update($id, $data);
            $updatedPigeon = $this->pigeonModel->getById($id);
            $this->renderJson($updatedPigeon);
        } catch (\Exception $e) {
            $this->renderJson(['error' => 'Failed to update pigeon'], 500);
        }
    }

    public function delete(int $id): void
    {
        $pigeon = $this->pigeonModel->getById($id);
        
        if (!$pigeon) {
            $this->renderJson(['error' => 'Pigeon not found'], 404);
            return;
        }
        
        try {
            $this->pigeonModel->delete($id);
            $this->renderJson(['message' => 'Pigeon deleted successfully']);
        } catch (\Exception $e) {
            $this->renderJson(['error' => 'Failed to delete pigeon'], 500);
        }
    }

    public function addForm(): void
    {
        $this->render('add-pigeon');
    }

    public function store(): void
    {
        $data = $this->getRequestData();
        
        $rules = [
            'pigeon_name' => ['required' => true, 'min' => 1, 'max' => 255],
            'name' => ['required' => true, 'min' => 1, 'max' => 255],
            'price' => ['required' => true, 'numeric' => true],
            'description' => ['max' => 1000],
            'image_path' => ['max' => 255]
        ];
        
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->render('add-pigeon', ['errors' => $errors, 'data' => $data]);
            return;
        }
        
        try {
            $this->pigeonModel->create($data);
            $this->redirect('/?success=Pigeon added successfully');
        } catch (\Exception $e) {
            $this->render('add-pigeon', [
                'errors' => ['general' => 'Failed to add pigeon. Please try again.'],
                'data' => $data
            ]);
        }
    }
}