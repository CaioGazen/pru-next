<?php

namespace App\Controllers;

use App\Models\Pigeon;

class PurchaseController extends BaseController
{
    private $pigeonModel;

    public function __construct()
    {
        $this->pigeonModel = new Pigeon();
    }

    public function index(): void
    {
        $pigeons = $this->pigeonModel->getAll();
        $this->render('purchase', ['pigeons' => $pigeons]);
    }

    public function process(): void
    {
        $data = $this->getRequestData();
        
        $rules = [
            'name' => ['required' => true, 'min' => 1],
            'card_number' => ['required' => true, 'min' => 13, 'max' => 19],
            'expiry_month' => ['required' => true],
            'expiry_year' => ['required' => true],
            'cvc' => ['required' => true, 'min' => 3, 'max' => 4],
            'payment_method' => ['required' => true]
        ];
        
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $pigeons = $this->pigeonModel->getAll();
            $this->render('purchase', [
                'errors' => $errors, 
                'data' => $data,
                'pigeons' => $pigeons
            ]);
            return;
        }
        
        // Simulate payment processing
        $success = rand(0, 1); // Random success/failure for demo
        
        if ($success) {
            $this->redirect('/?success=Purchase completed successfully');
        } else {
            $pigeons = $this->pigeonModel->getAll();
            $this->render('purchase', [
                'errors' => ['general' => 'Payment failed. Please try again.'],
                'data' => $data,
                'pigeons' => $pigeons
            ]);
        }
    }
}