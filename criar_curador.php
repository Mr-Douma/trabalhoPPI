<?php
require_once __DIR__ . '/app/config/Database.php';

try {
    $pdo = Database::getConnection();

    $email = 'admin@modoadulto.com.br';
    $login = 'admin';
    $senha_texto_limpo = 'senha123';

    $senha_hash = password_hash($senha_texto_limpo, PASSWORD_DEFAULT);

    $sql = "INSERT INTO curador (email, login, senha) VALUES (:email, :login, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':login' => $login,
        ':senha' => $senha_hash
    ]);

    echo "✅ Curador '{$login}' criado com sucesso! Já pode fazer login.";

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "❌ Erro: Este login ou e-mail já existe na base de dados.";
    } else {
        echo "❌ Erro ao criar curador: " . $e->getMessage();
    }
}