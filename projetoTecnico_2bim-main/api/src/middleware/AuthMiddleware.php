<?php
require_once "api/src/http/Response.php";
require_once "MeuTokenJWT.php";

class AuthMiddleware {
    
    public function validateToken(): bool {
        $headers = getallheaders();
        $authorization = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        if (empty($authorization)) {
            $this->sendUnauthorizedResponse('Token não fornecido');
            return false;
        }
        
        $token = str_replace('Bearer ', '', $authorization);
        $jwt = new MeuTokenJWT();
        
        if (!$jwt->validateToken($token)) {
            $this->sendUnauthorizedResponse('Token inválido ou expirado');
            return false;
        }
        
        return true;
    }
    
    private function sendUnauthorizedResponse(string $message): never {
        (new Response(
            success: false,
            message: $message,
            error: [
                'code' => 'unauthorized',
                'message' => $message
            ],
            httpCode: 401
        ))->send();
        exit();
    }
}
?>
