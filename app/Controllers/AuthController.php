<?php
class AuthController {
    private AutenticadorService $authService;

    public function __construct() {
        $this->authService = new AutenticadorService();
    }

    public function login(): void {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = trim($_POST['login'] ?? '');
            $senha = $_POST['senha'] ?? '';

            if ($this->authService->autenticar($login, $senha)) {
                header("Location: index.php?rota=curador/painel");
                exit;
            } else {
                $erro = "Login ou senha inválidos.";
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void {
        AutenticadorService::logout();
    }
}
