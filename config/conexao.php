<?php

try {

    // Conexão com o banco de dados
    $pdo = new PDO(
        "sqlite:" . __DIR__ . "/../banco/doce_controle.db"
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("PRAGMA foreign_keys = ON");
    // Teste de escrita do banco
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS teste_permissao (
        id INTEGER PRIMARY KEY
    )");

    echo "Banco permite escrita!";
} catch (PDOException $e) {
    echo "Erro de escrita: " . $e->getMessage();
}

} catch (PDOException $e) {

    die("Erro no banco de dados: " . $e->getMessage());

}
?>
