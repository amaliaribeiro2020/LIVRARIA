<?php
require_once 'conexao.php';

$id = (int) ($_GET['id'] ?? 0);

// Buscar o livro selecionado
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

// Atualizar o livro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $categoria = trim($_POST['categoria']);
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    if ($titulo === '' || $autor === '' ||
        $categoria === '' || !is_numeric($preco) ||
        $preco < 0 || 
        filter_var($quantidade, FILTER_VALIDATE_INT) === false ||
        $quantidade < 0) {
        die("Preencha os campos corretamente.");
    }

    $sql = "UPDATE livros SET
            titulo = ?,
            autor = ?,
            categoria = ?,
            preco = ?,
            quantidade = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titulo,
        $autor,
        $categoria,
        $preco,
        $quantidade,
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Livraremos do Mal</h1>
    <p>Editar livro</p>
</header>

<main>

    <h2>Editar informações do livro</h2>

    <form method="POST">

        <label>Título:</label>
        <input type="text" name="titulo"
        value="<?php echo htmlspecialchars($livro['titulo']); ?>" required>

        <label>Autor:</label>
        <input type="text" name="autor"
        value="<?php echo htmlspecialchars($livro['autor']); ?>" required>

        <label>Categoria:</label>
        <input type="text" name="categoria"
        value="<?php echo htmlspecialchars($livro['categoria']); ?>" required>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" min="0"
        value="<?php echo $livro['preco']; ?>" required>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" min="0"
        value="<?php echo $livro['quantidade']; ?>" required>

        <button type="submit">Salvar alterações</button>

    </form>

    <nav>
        <a href="index.php">Voltar ao início</a>
    </nav>

</main>

</body>
</html>