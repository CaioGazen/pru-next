<?php

namespace App\Controllers;

class BaseController
{
    protected function render(string $template, array $data = []): void
    {
        extract($data);
        $templatePath = __DIR__ . "/../../templates/{$template}.php";
        
        if (!file_exists($templatePath)) {
            throw new \Exception("Template not found: {$template}");
        }
        
        include $templatePath;
    }

    protected function renderJson(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function getRequestData(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') !== false) {
            $json = file_get_contents('php://input');
            return json_decode($json, true) ?? [];
        }
        
        return array_merge($_GET, $_POST);
    }

    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            if (isset($rule['required']) && $rule['required'] && empty($data[$field])) {
                $errors[$field] = "The {$field} field is required.";
                continue;
            }
            
            if (!empty($data[$field])) {
                if (isset($rule['min']) && strlen($data[$field]) < $rule['min']) {
                    $errors[$field] = "The {$field} must be at least {$rule['min']} characters.";
                }
                
                if (isset($rule['max']) && strlen($data[$field]) > $rule['max']) {
                    $errors[$field] = "The {$field} must not exceed {$rule['max']} characters.";
                }
                
                if (isset($rule['email']) && $rule['email'] && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "The {$field} must be a valid email address.";
                }
                
                if (isset($rule['numeric']) && $rule['numeric'] && !is_numeric($data[$field])) {
                    $errors[$field] = "The {$field} must be a number.";
                }
            }
        }
        
        return $errors;
    }
}