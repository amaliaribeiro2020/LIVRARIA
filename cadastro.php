
<?php
require_once 'conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $categoria = trim($_POST['categoria']);
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    if (
        $titulo !== '' &&
        $autor !== '' &&
        $categoria !== '' &&
        is_numeric($preco) &&
        $preco >= 0 &&
        filter_var($quantidade, FILTER_VALIDATE_INT) !== false &&
        $quantidade >= 0
    ) {

        $sql = "INSERT INTO livros
        (titulo, autor, categoria, preco, quantidade)
        VALUES (:titulo, :autor, :categoria, :preco, :quantidade)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':titulo' => $titulo,
            ':autor' => $autor,
            ':categoria' => $categoria,
            ':preco' => $preco,
            ':quantidade' => $quantidade
        ]);

        $mensagem = 'Livro cadastrado com sucesso!';

    } else {
        $mensagem = 'Preencha todos os campos corretamente.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Livro - Livraremos do Mal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Livraremos do Mal</h1>
    <p>Cadastro de livros</p>
</header>

<main>
    <h2>Cadastrar novo livro</h2>

    <?php if ($mensagem !== ''): ?>
        <p><?php echo htmlspecialchars($mensagem); ?></p>
    <?php endif; ?>

    <form method="POST" action="cadastro.php">

        <label>Título do livro:</label>
        <input type="text" name="titulo" required>

        <label>Autor:</label>
        <input type="text" name="autor" required>

        <label>Categoria:</label>
        <input type="text" name="categoria" required>

        <label>Preço (R$):</label>
        <input type="number" name="preco" step="0.01" min="0" required>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" min="0" step="1" required>

        <button type="submit">Cadastrar livro</button>

    </form>

    <nav>
        <a href="index.php">Voltar ao início</a>
    </nav>
</main>

</body>
</html>