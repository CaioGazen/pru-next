<?php

namespace App\Controllers;

use App\Models\Pigeon;

class HomeController extends BaseController
{
    private $pigeonModel;

    public function __construct()
    {
        $this->pigeonModel = new Pigeon();
    }

    public function index(): void
    {
        $pigeons = $this->pigeonModel->getAll();
        $this->render('home', ['pigeons' => $pigeons]);
    }

    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            $this->redirect('/');
            return;
        }
        
        $pigeons = $this->pigeonModel->search($query);
        $this->render('home', [
            'pigeons' => $pigeons,
            'searchQuery' => $query
        ]);
    }
}