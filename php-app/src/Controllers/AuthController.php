<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        $this->render('login');
    }

    public function login(): void
    {
        $data = $this->getRequestData();
        
        $rules = [
            'name' => ['required' => true, 'min' => 1],
            'password' => ['required' => true, 'min' => 1]
        ];
        
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->render('login', ['errors' => $errors, 'data' => $data]);
            return;
        }
        
        // Simple authentication (in real app, you'd check against database)
        if ($data['name'] === 'admin' && $data['password'] === 'password') {
            $_SESSION['user'] = [
                'id' => 1,
                'name' => $data['name'],
                'logged_in' => true
            ];
            
            $this->redirect('/?success=Login successful');
        } else {
            $this->render('login', [
                'errors' => ['general' => 'Invalid credentials'],
                'data' => $data
            ]);
        }
    }

    public function register(): void
    {
        $data = $this->getRequestData();
        
        $rules = [
            'name' => ['required' => true, 'min' => 1],
            'password' => ['required' => true, 'min' => 6],
            'confirm_password' => ['required' => true]
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Check if passwords match
        if (!empty($data['password']) && !empty($data['confirm_password']) && 
            $data['password'] !== $data['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (!empty($errors)) {
            $this->render('login', ['errors' => $errors, 'data' => $data, 'tab' => 'register']);
            return;
        }
        
        // Simple registration (in real app, you'd save to database)
        $_SESSION['user'] = [
            'id' => 1,
            'name' => $data['name'],
            'logged_in' => true
        ];
        
        $this->redirect('/?success=Registration successful');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/?success=Logged out successfully');
    }
}