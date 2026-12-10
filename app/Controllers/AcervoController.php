<?php
class AcervoController {
    private ConteudoRepository $repo;

    public function __construct() {
        $this->repo = new ConteudoRepository();
    }

    public function index(): void {
        require __DIR__ . '/../Views/acervo/index.php';
    }

    public function buscarJson(): void {
        header('Content-Type: application/json; charset=utf-8');
        $termo = $_GET['q'] ?? '';
        echo json_encode($this->repo->buscarAcervo($termo));
    }
}
