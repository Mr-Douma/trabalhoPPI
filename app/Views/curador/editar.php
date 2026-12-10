<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Conteúdo - Modo Adulto</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e6f0fa; padding: 20px; }
        .form-box { background: #fff; padding: 25px; max-width: 700px; margin: 0 auto; border-radius: 8px; border-top: 5px solid #0056b3; }
        .form-group { margin-bottom: 20px; }
        label { font-weight: bold; display: block; margin-bottom: 6px; color: #0056b3; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 10px; background: #f0f7ff; padding: 15px; border-radius: 4px; border: 1px solid #cce0ff; }
        .item-tema { display: none; margin-right: 15px; }
        .item-tema label { font-weight: normal; color: #333; cursor: pointer; }
        .badge { background-color: #e6f0fa; color: #0056b3; padding: 5px 10px; border-radius: 12px; font-weight: bold; text-transform: uppercase; display: inline-block; margin-bottom: 15px; }
        .btn { padding: 12px 20px; background-color: #0056b3; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .midia-fields { padding: 15px; background: #eef5fc; border-radius: 4px; border-left: 3px solid #0056b3; }
        .alert-success { color: #155724; background-color: #d4edda; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-danger { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Editar Conteúdo</h2>
        <a href="index.php?rota=curador/painel" style="color: #0056b3; text-decoration: none; font-weight: bold;">← Voltar ao Painel</a><br><br>

        <?php if ($mensagem): ?><div class="alert-success"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
        <?php if ($erro): ?><div class="alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

        <form method="POST" action="index.php?rota=curador/editar&id=<?= $conteudo['id'] ?>">
            <input type="hidden" name="id" value="<?= $conteudo['id'] ?>">
            <input type="hidden" name="tipo_midia" value="<?= htmlspecialchars($conteudo['tipo_midia']) ?>">

            <div class="badge">Formato: <?= htmlspecialchars($conteudo['tipo_midia']) ?></div>

            <div class="form-group">
                <label>Título do Conteúdo:</label>
                <input type="text" name="titulo" required value="<?= htmlspecialchars($conteudo['titulo']) ?>">
            </div>

            <div class="form-group">
                <label>Síntese/Descrição:</label>
                <textarea name="descricao" rows="3" required><?= htmlspecialchars($conteudo['descricao']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Nicho Principal (RN1):</label>
                <select name="id_nicho" id="select_nicho" onchange="filtrarTemas(true)" required>
                    <?php foreach ($nichos as $n): ?>
                        <option value="<?= $n['id_nicho'] ?>" <?= ($n['id_nicho'] == $conteudo['id_nicho']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($n['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Temas Relacionados (Selecione pelo menos um):</label>
                <div class="checkbox-group" id="container_temas">
                    <?php foreach ($temas as $t): ?>
                        <div class="item-tema tema-nicho-<?= $t['id_nicho'] ?>">
                            <label>
                                <input type="checkbox" name="temas[]" value="<?= $t['id_tema'] ?>" <?= in_array($t['id_tema'], $conteudo['temas_atuais']) ? 'checked' : '' ?>>
                                <?= htmlspecialchars($t['nome']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="midia-fields">
                <?php $midia = $conteudo['midia'] ?? []; ?>
                <?php if ($conteudo['tipo_midia'] === 'video'): ?>
                    <label>Link/URL do Vídeo:</label>
                    <input type="text" name="link_video" value="<?= htmlspecialchars($midia['link'] ?? '') ?>">
                <?php elseif ($conteudo['tipo_midia'] === 'podcast'): ?>
                    <label>Link/URL do Áudio do Podcast:</label>
                    <input type="text" name="link_podcast" value="<?= htmlspecialchars($midia['link'] ?? '') ?>">
                <?php elseif ($conteudo['tipo_midia'] === 'artigo'): ?>
                    <label>Subtítulo do Artigo:</label>
                    <input type="text" name="subtitulo_artigo" value="<?= htmlspecialchars($midia['subtitulo'] ?? '') ?>">
                    <label style="margin-top:10px;">Corpo do Texto:</label>
                    <textarea name="corpo_artigo" rows="8"><?= htmlspecialchars($midia['corpo_do_texto'] ?? '') ?></textarea>
                <?php elseif ($conteudo['tipo_midia'] === 'flashcard'): ?>
                    <label>Pergunta (Frente):</label>
                    <textarea name="pergunta_flashcard" rows="2"><?= htmlspecialchars($midia['pergunta_frente'] ?? '') ?></textarea>
                    <label style="margin-top:10px;">Resposta (Verso):</label>
                    <textarea name="resposta_flashcard" rows="3"><?= htmlspecialchars($midia['resposta_verso'] ?? '') ?></textarea>
                <?php endif; ?>
            </div>

            <br>
            <button type="submit" class="btn">Salvar Alterações</button>
        </form>
    </div>

    <script>
        function filtrarTemas(limpar = false) {
            const nichoId = document.getElementById('select_nicho').value;
            document.querySelectorAll('.item-tema').forEach(el => {
                el.style.display = 'none';
                if (limpar) el.querySelector('input').checked = false;
            });
            if (nichoId) {
                document.querySelectorAll('.tema-nicho-' + nichoId).forEach(el => el.style.display = 'block');
            }
        }
        window.onload = () => filtrarTemas(false);
    </script>
</body>
</html>