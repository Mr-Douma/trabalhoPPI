<?php
class AutenticadorService {
    private CuradorRepository $curadorRepo;

    public function __construct() {
        $this->curadorRepo = new CuradorRepository();
    }

    public function autenticar(string $login, string $senha): bool {
        $curador = $this->curadorRepo->buscarPorLoginOuEmail($login);

        if ($curador && (password_verify($senha, $curador['senha']) || $senha === $curador['senha'])) {
            $_SESSION['curador_id'] = $curador['id_curador'] ?? $curador['id'];
            $_SESSION['curador_nome'] = $curador['nome'] ?? $curador['login'];
            return true;
        }
        return false;
    }

    public static function verificarSessao(): void {
        if (!isset($_SESSION['curador_id'])) {
            header("Location: index.php?rota=auth/login");
            exit;
        }
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
        header("Location: index.php?rota=auth/login");
        exit;
    }
}