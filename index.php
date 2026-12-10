<?php
session_start();

require_once __DIR__ . '/app/config/Database.php';
require_once __DIR__ . '/app/Models/CuradorRepository.php';
require_once __DIR__ . '/app/Models/ConteudoRepository.php';
require_once __DIR__ . '/app/Services/AutenticadorService.php';
require_once __DIR__ . '/app/Controllers/AcervoController.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/CuradorController.php';

$rota = $_GET['rota'] ?? 'acervo/index';

switch ($rota) {
    // Rotas Públicas
    case 'acervo/index':
        (new AcervoController())->index();
        break;
    case 'acervo/buscar':
        (new AcervoController())->buscarJson();
        break;

    // Rotas de Autenticação
    case 'auth/login':
        (new AuthController())->login();
        break;
    case 'auth/logout':
        (new AuthController())->logout();
        break;

    // Rotas Administrativas (Curador)
    case 'curador/painel':
        (new CuradorController())->painel();
        break;
    case 'curador/cadastrar':
        (new CuradorController())->cadastrar();
        break;
    case 'curador/editar':
        (new CuradorController())->editar();
        break;
    case 'curador/excluir':
        (new CuradorController())->excluir();
        break;

    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}