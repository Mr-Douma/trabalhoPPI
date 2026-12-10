<?php
class CuradorRepository {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function buscarPorLoginOuEmail(string $identificador): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM curador WHERE login = :id OR email = :id LIMIT 1");
        $stmt->execute([':id' => $identificador]);
        $curador = $stmt->fetch(PDO::FETCH_ASSOC);
        return $curador ?: null;
    }
}