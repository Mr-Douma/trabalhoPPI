<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Adulto - Apoio à Autonomia</title>
    <style>
        :root {
            --primary-blue: #0056b3;
            --dark-blue: #003d80;
            --light-blue: #e6f0fa;
            --white: #ffffff;
            --dark-text: #333333;
            --gray-border: #cce0ff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--light-blue); color: var(--dark-text); min-height: 100vh; display: flex; flex-direction: column; }
        header { background-color: var(--primary-blue); color: var(--white); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        header h1 { font-size: 1.8rem; }
        nav a { color: var(--white); text-decoration: none; margin-left: 15px; font-weight: bold; }
        .search-container { margin: 2rem auto 1rem auto; text-align: center; width: 90%; max-width: 600px; }
        .search-container input { width: 75%; padding: 12px; border: 2px solid var(--primary-blue); border-radius: 6px 0 0 6px; outline: none; }
        .search-container button { width: 20%; padding: 12px; background-color: var(--primary-blue); color: var(--white); border: 2px solid var(--primary-blue); cursor: pointer; border-radius: 0 6px 6px 0; font-weight: bold; }
        .content-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; padding: 2rem; max-width: 1200px; margin: 0 auto; width: 100%; }
        .card { background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-header { margin-bottom: 10px; display: flex; gap: 5px; }
        .card h3 { color: var(--primary-blue); margin: 10px 0; }
        .card p { font-size: 0.95rem; color: #555; line-height: 1.4; margin-bottom: 15px; }
        .badge { background-color: var(--light-blue); color: var(--primary-blue); padding: 4px 10px; font-size: 0.75rem; border-radius: 12px; font-weight: bold; text-transform: uppercase; }
        .btn-acessar { background-color: var(--primary-blue); color: var(--white); border: none; padding: 10px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; z-index: 1000; padding: 20px; }
        .modal-content { background: var(--white); width: 100%; max-width: 700px; max-height: 85vh; overflow-y: auto; border-radius: 8px; padding: 25px; position: relative; border-top: 6px solid var(--primary-blue); }
        .close-modal { position: absolute; top: 15px; right: 20px; font-size: 1.8rem; cursor: pointer; color: #888; font-weight: bold; }
        .flashcard-box { background: var(--light-blue); border: 2px dashed var(--primary-blue); padding: 20px; border-radius: 8px; text-align: center; margin-top: 15px; }
        .flashcard-resposta { display: none; margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--gray-border); color: #0056b3; font-weight: bold; }
        .contatos { background-color: var(--white); padding: 2rem; text-align: center; margin-top: auto; border-top: 4px solid var(--primary-blue); }
    </style>
</head>
<body>
    <header>
        <h1>Modo Adulto</h1>
        <nav>
            <a href="#acervo">Acervo</a>
            <a href="#contatos">Contatos</a>
            <a href="index.php?rota=auth/login">Área do Curador</a>
        </nav>
    </header>
    <div class="search-container">
        <input type="text" id="searchInput" placeholder="Pesquise por nicho, tema ou palavra-chave...">
        <button type="button" onclick="buscarAcervo()">Buscar</button>
    </div>
    <main>
        <div id="acervo" class="content-grid"></div>
    </main>
    <div id="mediaModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="fecharModal()">&times;</span>
            <div id="modalHeader"></div>
            <div id="modalBody" style="margin-top: 15px; line-height: 1.6;"></div>
        </div>
    </div>
    <section id="contatos" class="contatos">
        <h2>Contatos dos Curadores</h2>
        <p>Email: <strong>suporte@modoadulto.com.br</strong></p>
    </section>
    <script>
        let acervoDados = [];
        async function buscarAcervo() {
            const query = document.getElementById('searchInput').value;
            const container = document.getElementById('acervo');
            try {
                const response = await fetch(`index.php?rota=acervo/buscar&q=${encodeURIComponent(query)}`);
                acervoDados = await response.json();
                container.innerHTML = '';

                if (acervoDados.length === 0) {
                    container.innerHTML = '<p style="grid-column: 1/-1; text-align:center;">Nenhum conteúdo encontrado.</p>';
                    return;
                }
                acervoDados.forEach((item, index) => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.innerHTML = `
                        <div>
                            <div class="card-header">
                                <span class="badge">${item.tipo_midia}</span>
                                <span class="badge">${item.nicho_nome}</span>
                            </div>
                            <h3>${escapeHtml(item.titulo)}</h3>
                            <p>${escapeHtml(item.descricao)}</p>
                        </div>
                        <button type="button" class="btn-acessar" onclick="abrirConteudo(${index})">Acessar Conteúdo</button>
                    `;
                    container.appendChild(card);
                });
            } catch (e) {
                container.innerHTML = '<p style="grid-column: 1/-1; text-align:center; color:red;">Erro ao carregar o acervo.</p>';
            }
        }
        function corrigirLink(link) {
            if (!link) return '#';
            return (!link.startsWith('http://') && !link.startsWith('https://')) ? 'https://' + link : link;
        }
        function abrirConteudo(index) {
            const item = acervoDados[index];
            document.getElementById('modalHeader').innerHTML = `
                <span class="badge">${item.tipo_midia}</span>
                <span class="badge">${item.nicho_nome}</span>
                <h2 style="color: #0056b3; margin-top: 10px;">${escapeHtml(item.titulo)}</h2>
                <p style="color: #666; font-size: 0.9rem;">Publicado em: ${item.data_publicacao}</p>
            `;
            let html = `<p><strong>Síntese:</strong> ${escapeHtml(item.descricao)}</p><hr style="margin: 15px 0; border: 0; border-top: 1px solid #cce0ff;">`;
            if (item.tipo_midia === 'video') {
                html += `<p><a href="${escapeHtml(corrigirLink(item.link_ou_arquivo_do_video))}" target="_blank" class="btn-acessar" style="display:inline-block; text-decoration:none; width:auto; padding:10px 20px;">Assistir Vídeo Externo 🔗</a></p>`;
            } else if (item.tipo_midia === 'artigo') {
                html += `<h3>${escapeHtml(item.subtitulo || '')}</h3><div style="margin-top:15px; white-space:pre-line;">${escapeHtml(item.corpo_do_texto || '')}</div>`;
            } else if (item.tipo_midia === 'podcast') {
                html += `<p><a href="${escapeHtml(corrigirLink(item.link_ou_arquivo_de_audio))}" target="_blank" class="btn-acessar" style="display:inline-block; text-decoration:none; width:auto; padding:10px 20px;">Acessar Áudio do Podcast 🔗</a></p>`;
            } else if (item.tipo_midia === 'flashcard') {
                html += `
                    <div class="flashcard-box">
                        <h3>Pergunta:</h3>
                        <p style="font-size:1.1rem; margin-top:10px;">${escapeHtml(item.pergunta_frente || '')}</p>
                        <button type="button" class="btn-acessar" style="margin-top:15px; width:auto; padding:8px 15px;" onclick="toggleResposta()">Mostrar Resposta</button>
                        <div id="respostaFlashcard" class="flashcard-resposta">
                            <h4>Resposta:</h4>
                            <p style="margin-top:5px;">${escapeHtml(item.resposta_verso || '')}</p>
                        </div>
                    </div>`;
            }
            document.getElementById('modalBody').innerHTML = html;
            document.getElementById('mediaModal').style.display = 'flex';
        }
        function toggleResposta() {
            const resp = document.getElementById('respostaFlashcard');
            resp.style.display = resp.style.display === 'block' ? 'none' : 'block';
        }
        function fecharModal() {
            document.getElementById('mediaModal').style.display = 'none';
        }
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
        }
        window.onload = buscarAcervo;
    </script>
</body>
</html>