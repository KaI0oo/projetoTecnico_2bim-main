<?php
require_once "api/src/http/Response.php";
require_once "MeuTokenJWT.php";

class LoginControl {
    
    // Credenciais fixas para demonstração
    private const VALID_EMAIL = 'admin@admin.com';
    private const VALID_PASSWORD = '123456';
    
    public function autenticar(stdClass $stdLogin): string {
        // Verifica as credenciais
        if ($stdLogin->login->email !== self::VALID_EMAIL || 
            $stdLogin->login->senha !== self::VALID_PASSWORD) {
            $this->sendErrorResponse('Email ou senha inválidos');
        }
        
        // Gera o token JWT
        $claims = new stdClass();
        $claims->name = 'Administrador';
        $claims->email = $stdLogin->login->email;
        $claims->role = 'admin';
        $claims->idFuncionario = 1;
        
        $jwt = new MeuTokenJWT();
        $token = $jwt->gerarToken($claims);
        
        return $token;
    }
    
    private function sendErrorResponse(string $message): never {
        (new Response(
            success: false,
            message: 'Erro de autenticação',
            error: [
                'code' => 'auth_error',
                'message' => $message
            ],
            httpCode: 401
        ))->send();
        exit();
    }
}
?>
