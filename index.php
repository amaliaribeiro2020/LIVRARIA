<?php
require_once 'conexao.php';

$livros = $pdo->query("SELECT * FROM livros")->fetchAll(PDO::FETCH_ASSOC);
$totalLivros = count($livros);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livraremos do Mal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Livraremos do Mal</h1>
    <p>Sistema de gerenciamento de livros</p>
</header>

<main>
    <h2>Bem-vindo à Livraremos do Mal!</h2>

    <section class="card">
        <h3>Total de livros cadastrados</h3>
        <p class="numero"><?php echo $totalLivros; ?></p>
    </section>

    <nav>
        <a href="cadastro.php">Cadastrar livro</a>
    </nav>

    <h2>Nosso acervo</h2>
    <input type="text" id="pesquisa"
placeholder="Pesquisar pelo título do livro...">

    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?php echo htmlspecialchars($livro['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($livro['autor']); ?></td>
                    <td><?php echo htmlspecialchars($livro['categoria']); ?></td>
                    <td>R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $livro['quantidade']; ?></td>
                    <td>
    <a href="editar.php?id=<?php echo $livro['id']; ?>">
        Editar
    </a>

    <a href="excluir.php?id=<?php echo $livro['id']; ?>">
        Excluir
    </a>
</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>
<script src="script.js"></script>
</body>
</html>