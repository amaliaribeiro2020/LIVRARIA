<?php
require_once 'conexao.php';

$id = (int) ($_GET['id'] ?? 0);

// Buscar o livro
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("DELETE FROM livros WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Livraremos do Mal</h1>
    <p>Excluir livro</p>
</header>

<main>

    <h2>Confirmar exclusão</h2>

    <form method="POST">

        <p>Tem certeza que deseja excluir o livro:</p>

        <h2><?php echo htmlspecialchars($livro['titulo']); ?></h2>

        <button type="submit" style="background-color: #b83232;">
            Confirmar exclusão
        </button>

    </form>

    <nav>
        <a href="index.php">Cancelar</a>
    </nav>

</main>

</body>
</html>