<?php
class Login {
    private $router;

    public function __construct($router) {
        $this->router = $router;
        $this->setupLoginRoutes();
    }

    private function setupLoginRoutes()
    {
        $this->router->post('/logar', function (): void {
            try {
                // Obtém o corpo da requisição
                $requestBody = file_get_contents("php://input");

                // Middleware de login
                $loginMiddleware = new LoginMiddleware();
                $stdLogin = $loginMiddleware->stringJsonToStdClass($requestBody);

                // Validações de email e senha
                $loginMiddleware
                    ->isValidEmail($stdLogin->login->email)
                    ->isValidSenha($stdLogin->login->senha);

                // Controle de login
                $loginControl = new LoginControl();
                $token = $loginControl->autenticar($stdLogin);

                // Resposta de sucesso com o token gerado
                $this->sendSuccessResponse([
                    'message' => 'Login efetuado com sucesso',
                    'token' => $token
                ]);
            } catch (Throwable $throwable) {
                // Resposta de erro
                $this->sendErrorResponse(
                    throwable: $throwable,
                    message: 'Erro ao efetuar login'
                );
            }
        });
    }

    // Adicione aqui os métodos sendSuccessResponse e sendErrorResponse se necessário
}
?>