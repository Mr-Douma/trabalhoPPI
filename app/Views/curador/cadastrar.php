<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Conteúdo - Modo Adulto</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e6f0fa; padding: 20px; }
        .form-box { background: #fff; padding: 25px; max-width: 700px; margin: 0 auto; border-radius: 8px; border-top: 5px solid #0056b3; }
        .form-group { margin-bottom: 20px; }
        label { font-weight: bold; display: block; margin-bottom: 6px; color: #0056b3; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 10px; background: #f0f7ff; padding: 15px; border-radius: 4px; border: 1px solid #cce0ff; }
        .item-tema { display: none; margin-right: 15px; }
        .item-tema label { font-weight: normal; color: #333; cursor: pointer; }
        .btn { padding: 12px 20px; background-color: #0056b3; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .midia-fields { display: none; margin-top: 15px; padding: 15px; background: #eef5fc; border-radius: 4px; border-left: 3px solid #0056b3; }
        .alert-success { color: #155724; background-color: #d4edda; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-danger { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Cadastrar Novo Conteúdo</h2>
        <a href="index.php?rota=curador/painel" style="color: #0056b3; text-decoration: none; font-weight: bold;">← Voltar ao Painel</a><br><br>

        <?php if ($mensagem): ?><div class="alert-success"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
        <?php if ($erro): ?><div class="alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

        <form method="POST" action="index.php?rota=curador/cadastrar">
            <div class="form-group">
                <label>Título do Conteúdo:</label>
                <input type="text" name="titulo" required>
            </div>

            <div class="form-group">
                <label>Síntese/Descrição:</label>
                <textarea name="descricao" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Nicho Principal (RN1):</label>
                <select name="id_nicho" id="select_nicho" onchange="filtrarTemas()" required>
                    <option value="">-- Selecione um Nicho --</option>
                    <?php foreach ($nichos as $n): ?>
                        <option value="<?= $n['id_nicho'] ?>"><?= htmlspecialchars($n['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Temas Relacionados (Selecione pelo menos um):</label>
                <p id="msg_nicho" style="font-size: 0.9rem; color: #666;"><em>Selecione um Nicho acima para ver os temas.</em></p>
                <div class="checkbox-group" id="container_temas" style="display: none;">
                    <?php foreach ($temas as $t): ?>
                        <div class="item-tema tema-nicho-<?= $t['id_nicho'] ?>">
                            <label><input type="checkbox" name="temas[]" value="<?= $t['id_tema'] ?>"> <?= htmlspecialchars($t['nome']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Tipo de Mídia:</label>
                <select name="tipo_midia" id="tipo_midia" onchange="mostrarCamposMidia()" required>
                    <option value="">-- Selecione o formato --</option>
                    <option value="video">Vídeo</option>
                    <option value="artigo">Artigo</option>
                    <option value="podcast">Podcast</option>
                    <option value="flashcard">Flashcard</option>
                </select>
            </div>

            <div id="field_video" class="midia-fields">
                <label>Link/URL do Vídeo:</label>
                <input type="text" name="link_video" placeholder="https://youtube.com/...">
            </div>

            <div id="field_artigo" class="midia-fields">
                <label>Subtítulo do Artigo:</label>
                <input type="text" name="subtitulo_artigo">
                <label style="margin-top:10px;">Corpo do Texto:</label>
                <textarea name="corpo_artigo" rows="6"></textarea>
            </div>

            <div id="field_podcast" class="midia-fields">
                <label>Link/URL do Áudio do Podcast:</label>
                <input type="text" name="link_podcast" placeholder="https://spotify.com/...">
            </div>

            <div id="field_flashcard" class="midia-fields">
                <label>Pergunta (Frente):</label>
                <textarea name="pergunta_flashcard" rows="2"></textarea>
                <label style="margin-top:10px;">Resposta (Verso):</label>
                <textarea name="resposta_flashcard" rows="2"></textarea>
            </div>

            <br>
            <button type="submit" class="btn">Salvar Conteúdo</button>
        </form>
    </div>

    <script>
        function filtrarTemas() {
            const nichoId = document.getElementById('select_nicho').value;
            const container = document.getElementById('container_temas');
            const msg = document.getElementById('msg_nicho');

            document.querySelectorAll('.item-tema').forEach(el => {
                el.style.display = 'none';
                el.querySelector('input').checked = false;
            });

            if (nichoId) {
                msg.style.display = 'none';
                container.style.display = 'flex';
                document.querySelectorAll('.tema-nicho-' + nichoId).forEach(el => el.style.display = 'block');
            } else {
                msg.style.display = 'block';
                container.style.display = 'none';
            }
        }

        function mostrarCamposMidia() {
            document.querySelectorAll('.midia-fields').forEach(el => el.style.display = 'none');
            const tipo = document.getElementById('tipo_midia').value;
            if (tipo) document.getElementById('field_' + tipo).style.display = 'block';
        }
    </script>
</body>
</html>