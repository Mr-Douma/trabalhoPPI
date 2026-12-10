<?php
class CuradorController
{
    private ConteudoRepository $repo;
    public function __construct()
    {
        AutenticadorService::verificarSessao();
        $this->repo = new ConteudoRepository();
    }
    public function painel(): void
    {
        $conteudos = $this->repo->listarTodos();
        require __DIR__ . '/../Views/curador/painel.php';
    }
    public function cadastrar(): void
    {
        $mensagem = '';
        $erro = '';
        $nichos = $this->repo->listarNichos();
        $temas = $this->repo->listarTemas();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'titulo' => trim($_POST['titulo'] ?? ''),
                'descricao' => trim($_POST['descricao'] ?? ''),
                'tipo_midia' => $_POST['tipo_midia'] ?? '',
                'id_nicho' => $_POST['id_nicho'] ?? '',
                'temas' => $_POST['temas'] ?? [],
                'id_curador' => $_SESSION['curador_id'],
                'link_video' => trim($_POST['link_video'] ?? ''),
                'subtitulo_artigo' => trim($_POST['subtitulo_artigo'] ?? ''),
                'corpo_artigo' => trim($_POST['corpo_artigo'] ?? ''),
                'link_podcast' => trim($_POST['link_podcast'] ?? ''),
                'pergunta_flashcard' => trim($_POST['pergunta_flashcard'] ?? ''),
                'resposta_flashcard' => trim($_POST['resposta_flashcard'] ?? ''),
            ];
            if (empty($dados['titulo']) || empty($dados['descricao']) || empty($dados['tipo_midia']) || empty($dados['id_nicho'])) {
                $erro = "Preencha todos os campos obrigatórios.";
            } elseif (count($dados['temas']) < 1) {
                $erro = "É obrigatório selecionar pelo menos um Tema (RN1).";
            } else {
                try {
                    $this->repo->cadastrar($dados);
                    $mensagem = "Conteúdo cadastrado com sucesso!";
                } catch (Exception $e) {
                    $erro = "Erro ao cadastrar: " . $e->getMessage();
                }
            }
        }
        require __DIR__ . '/../Views/curador/cadastrar.php';
    }
    public function editar(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        if (!$id) {
            header("Location: index.php?rota=curador/painel");
            exit;
        }
        $mensagem = '';
        $erro = '';
        $nichos = $this->repo->listarNichos();
        $temas = $this->repo->listarTemas();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'titulo' => trim($_POST['titulo'] ?? ''),
                'descricao' => trim($_POST['descricao'] ?? ''),
                'tipo_midia' => $_POST['tipo_midia'] ?? '',
                'id_nicho' => $_POST['id_nicho'] ?? '',
                'temas' => $_POST['temas'] ?? [],
                'link_video' => trim($_POST['link_video'] ?? ''),
                'subtitulo_artigo' => trim($_POST['subtitulo_artigo'] ?? ''),
                'corpo_artigo' => trim($_POST['corpo_artigo'] ?? ''),
                'link_podcast' => trim($_POST['link_podcast'] ?? ''),
                'pergunta_flashcard' => trim($_POST['pergunta_flashcard'] ?? ''),
                'resposta_flashcard' => trim($_POST['resposta_flashcard'] ?? ''),
            ];
            if (empty($dados['titulo']) || empty($dados['descricao']) || empty($dados['id_nicho'])) {
                $erro = "Título, síntese e nicho são obrigatórios.";
            } elseif (count($dados['temas']) < 1) {
                $erro = "Selecione pelo menos um Tema (RN1).";
            } else {
                try {
                    $this->repo->editar($id, $dados);
                    $mensagem = "Conteúdo atualizado com sucesso!";
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }
        $conteudo = $this->repo->buscarPorId($id);
        if (!$conteudo) {
            die("Conteúdo não encontrado.");
        }

        require __DIR__ . '/../Views/curador/editar.php';
    }
    public function excluir(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id) {
            $this->repo->excluir($id);
        }
        header("Location: index.php?rota=curador/painel");
        exit;
    }
}