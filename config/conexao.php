
<?php

try {

    // Conexão com o banco de dados
    $pdo = new PDO(
        "sqlite:" . __DIR__ . "/../banco/doce_controle.db"
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("PRAGMA foreign_keys = ON");







} catch (PDOException $e) {

    die("Erro no banco de dados: " . $e->getMessage());

}
?>
