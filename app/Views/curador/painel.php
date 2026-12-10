<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Curador - Modo Adulto</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e6f0fa; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #0056b3; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { color: #0056b3; margin: 0; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; color: #fff; }
        .btn-primary { background-color: #0056b3; }
        .btn-warning { background-color: #f0ad4e; padding: 5px 10px; font-size: 0.85rem; }
        .btn-danger { background-color: #d9534f; padding: 5px 10px; font-size: 0.85rem; }
        .btn-secondary { background-color: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #0056b3; color: #fff; }
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; background-color: #e6f0fa; color: #0056b3; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Gestão do Acervo - Modo Adulto</h1>
            <div>
                <a href="index.php?rota=curador/cadastrar" class="btn btn-primary">+ Cadastrar Conteúdo</a>
                <a href="index.php?rota=auth/logout" class="btn btn-secondary">Sair</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Nicho</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($conteudos)): ?>
                    <tr><td colspan="5">Nenhum conteúdo cadastrado até o momento.</td></tr>
                <?php else: ?>
                    <?php foreach ($conteudos as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['titulo']) ?></td>
                            <td><span class="badge"><?= strtoupper($item['tipo_midia']) ?></span></td>
                            <td><?= htmlspecialchars($item['nicho_nome']) ?></td>
                            <td><?= date('d/m/Y', strtotime($item['data_publicacao'])) ?></td>
                            <td>
                                <a href="index.php?rota=curador/editar&id=<?= $item['id'] ?>" class="btn btn-warning">Editar</a>
                                <a href="index.php?rota=curador/excluir&id=<?= $item['id'] ?>" class="btn btn-danger" onclick="return confirm('Deseja realmente remover este conteúdo?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>