<?php
require_once "api/src/http/Response.php";

class LoginMiddleware {
    
    public function stringJsonToStdClass($requestBody): stdClass {
        $stdLogin = json_decode($requestBody);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->sendErrorResponse('JSON inválido');
        }
        
        if (!isset($stdLogin->login)) {
            $this->sendErrorResponse('Objeto login não fornecido');
        }
        
        if (!isset($stdLogin->login->email)) {
            $this->sendErrorResponse('Email não fornecido');
        }
        
        if (!isset($stdLogin->login->senha)) {
            $this->sendErrorResponse('Senha não fornecida');
        }
        
        return $stdLogin;
    }
    
    public function isValidEmail($email): self {
        if (empty($email)) {
            $this->sendErrorResponse('Email não pode estar vazio');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->sendErrorResponse('Email inválido');
        }
        
        return $this;
    }
    
    public function isValidSenha($senha): self {
        if (empty($senha)) {
            $this->sendErrorResponse('Senha não pode estar vazia');
        }
        
        if (strlen($senha) < 6) {
            $this->sendErrorResponse('Senha deve ter pelo menos 6 caracteres');
        }
        
        return $this;
    }
    
    private function sendErrorResponse(string $message): never {
        (new Response(
            success: false,
            message: 'Erro de validação',
            error: [
                'code' => 'validation_error',
                'message' => $message
            ],
            httpCode: 400
        ))->send();
        exit();
    }
}
?>
