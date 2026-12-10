<?php
class ConteudoRepository {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function listarTodos(): array {
        $sql = "SELECT c.id, c.titulo, c.tipo_midia, c.data_publicacao, n.nome AS nicho_nome 
                FROM conteudo c
                INNER JOIN nicho n ON c.id_nicho = n.id_nicho
                ORDER BY c.data_publicacao DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarAcervo(string $query = ''): array {
        $sql = "SELECT 
                    c.id, c.titulo, c.descricao, c.tipo_midia, c.data_publicacao,
                    n.nome AS nicho_nome,
                    v.link_ou_arquivo_do_video,
                    a.subtitulo, a.corpo_do_texto,
                    p.link_ou_arquivo_de_audio,
                    f.pergunta_frente, f.resposta_verso
                FROM conteudo c
                INNER JOIN nicho n ON c.id_nicho = n.id_nicho
                LEFT JOIN video v ON c.id = v.id_conteudo
                LEFT JOIN artigo a ON c.id = a.id_conteudo
                LEFT JOIN podcast p ON c.id = p.id_conteudo
                LEFT JOIN flashcards f ON c.id = f.id_conteudo
                WHERE c.titulo LIKE :busca OR c.descricao LIKE :busca OR n.nome LIKE :busca
                ORDER BY c.data_publicacao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':busca' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM conteudo WHERE id = ?");
        $stmt->execute([$id]);
        $conteudo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$conteudo) return null;

        // Busca temas vinculados
        $stmtTemas = $this->pdo->prepare("SELECT id_tema FROM conteudo_tema WHERE id_conteudo = ?");
        $stmtTemas->execute([$id]);
        $conteudo['temas_atuais'] = $stmtTemas->fetchAll(PDO::FETCH_COLUMN);

        // Busca dados específicos da mídia
        $tipo = $conteudo['tipo_midia'];
        if ($tipo === 'video') {
            $stmtM = $this->pdo->prepare("SELECT link_ou_arquivo_do_video AS link FROM video WHERE id_conteudo = ?");
        } elseif ($tipo === 'podcast') {
            $stmtM = $this->pdo->prepare("SELECT link_ou_arquivo_de_audio AS link FROM podcast WHERE id_conteudo = ?");
        } elseif ($tipo === 'artigo') {
            $stmtM = $this->pdo->prepare("SELECT subtitulo, corpo_do_texto FROM artigo WHERE id_conteudo = ?");
        } elseif ($tipo === 'flashcard') {
            $stmtM = $this->pdo->prepare("SELECT pergunta_frente, resposta_verso FROM flashcards WHERE id_conteudo = ?");
        }

        if (isset($stmtM)) {
            $stmtM->execute([$id]);
            $conteudo['midia'] = $stmtM->fetch(PDO::FETCH_ASSOC) ?: [];
        }

        return $conteudo;
    }

    public function listarNichos(): array {
        return $this->pdo->query("SELECT * FROM nicho ORDER BY id_nicho")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarTemas(): array {
        return $this->pdo->query("SELECT * FROM tema ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cadastrar(array $dados): void {
        try {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO conteudo (titulo, descricao, data_publicacao, tipo_midia, id_nicho, id_curador) 
                    VALUES (:titulo, :descricao, CURDATE(), :tipo_midia, :id_nicho, :id_curador)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':titulo'     => $dados['titulo'],
                ':descricao'  => $dados['descricao'],
                ':tipo_midia' => $dados['tipo_midia'],
                ':id_nicho'   => $dados['id_nicho'],
                ':id_curador' => $dados['id_curador']
            ]);
            $idConteudo = (int) $this->pdo->lastInsertId();

            $stmtTema = $this->pdo->prepare("INSERT INTO conteudo_tema (id_conteudo, id_tema) VALUES (?, ?)");
            foreach ($dados['temas'] as $idTema) {
                $stmtTema->execute([$idConteudo, $idTema]);
            }

            $tipo = $dados['tipo_midia'];
            if ($tipo === 'video') {
                $this->pdo->prepare("INSERT INTO video (id_conteudo, link_ou_arquivo_do_video) VALUES (?, ?)")
                          ->execute([$idConteudo, $dados['link_video']]);
            } elseif ($tipo === 'artigo') {
                $this->pdo->prepare("INSERT INTO artigo (id_conteudo, subtitulo, corpo_do_texto) VALUES (?, ?, ?)")
                          ->execute([$idConteudo, $dados['subtitulo_artigo'], $dados['corpo_artigo']]);
            } elseif ($tipo === 'podcast') {
                $this->pdo->prepare("INSERT INTO podcast (id_conteudo, link_ou_arquivo_de_audio) VALUES (?, ?)")
                          ->execute([$idConteudo, $dados['link_podcast']]);
            } elseif ($tipo === 'flashcard') {
                $this->pdo->prepare("INSERT INTO flashcards (id_conteudo, pergunta_frente, resposta_verso) VALUES (?, ?, ?)")
                          ->execute([$idConteudo, $dados['pergunta_flashcard'], $dados['resposta_flashcard']]);
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function editar(int $id, array $dados): void {
        try {
            $this->pdo->beginTransaction();

            $this->pdo->prepare("UPDATE conteudo SET titulo = ?, descricao = ?, id_nicho = ? WHERE id = ?")
                      ->execute([$dados['titulo'], $dados['descricao'], $dados['id_nicho'], $id]);

            $this->pdo->prepare("DELETE FROM conteudo_tema WHERE id_conteudo = ?")->execute([$id]);
            $stmtTema = $this->pdo->prepare("INSERT INTO conteudo_tema (id_conteudo, id_tema) VALUES (?, ?)");
            foreach ($dados['temas'] as $idTema) {
                $stmtTema->execute([$id, $idTema]);
            }

            $tipo = $dados['tipo_midia'];
            if ($tipo === 'video') {
                $this->pdo->prepare("UPDATE video SET link_ou_arquivo_do_video = ? WHERE id_conteudo = ?")
                          ->execute([$dados['link_video'], $id]);
            } elseif ($tipo === 'podcast') {
                $this->pdo->prepare("UPDATE podcast SET link_ou_arquivo_de_audio = ? WHERE id_conteudo = ?")
                          ->execute([$dados['link_podcast'], $id]);
            } elseif ($tipo === 'artigo') {
                $this->pdo->prepare("UPDATE artigo SET subtitulo = ?, corpo_do_texto = ? WHERE id_conteudo = ?")
                          ->execute([$dados['subtitulo_artigo'], $dados['corpo_artigo'], $id]);
            } elseif ($tipo === 'flashcard') {
                $this->pdo->prepare("UPDATE flashcards SET pergunta_frente = ?, resposta_verso = ? WHERE id_conteudo = ?")
                          ->execute([$dados['pergunta_flashcard'], $dados['resposta_flashcard'], $id]);
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function excluir(int $id): void {
        $this->pdo->prepare("DELETE FROM conteudo WHERE id = ?")->execute([$id]);
    }
}