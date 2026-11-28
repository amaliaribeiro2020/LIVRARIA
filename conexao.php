<?php

try {

    $pdo = new PDO('sqlite:' . __DIR__ . '/livraria.db');

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $sql = file_get_contents(__DIR__ . '/banco.sql');

    $pdo->exec($sql);

} catch (PDOException $erro) {

    die("Erro na conexão: " . $erro->getMessage());

}