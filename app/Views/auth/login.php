<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login do Curador - Modo Adulto</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e6f0fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 30px; border-radius: 8px; width: 100%; max-width: 380px; border-top: 5px solid #0056b3; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #0056b3; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; color: #0056b3; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background-color: #0056b3; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn:hover { background-color: #003d80; }
        .erro { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; }
        .voltar { display: block; text-align: center; margin-top: 15px; color: #0056b3; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Área do Curador</h2>
        <?php if (!empty($erro)): ?><div class="erro"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <form method="POST" action="index.php?rota=auth/login">
            <div class="form-group">
                <label>Login ou E-mail:</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Senha:</label>
                <input type="password" name="senha" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
        </form>
        <a href="index.php?rota=acervo/index" class="voltar">← Voltar ao Acervo Público</a>
    </div>
</body>
</html>