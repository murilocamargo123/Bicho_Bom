<?php


include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM pets
        WHERE nome_pet LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Produtos | Estoque Fácil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Estoque Fácil</h1>
        <p class="subtitulo">Produtos cadastrados na loja</p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa"
                placeholder="Digite o nome do produto">
                <button type="submit">Pesquisar</button>
                <a href="listar.php">Limpar</a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Nome_Pet</th>
                    <th>Raça</th>
                    <th>Idade</th>

                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id_pet"]; ?></td>
                        <td>
                        <?php if ($produto["foto_pet"]): ?>
                            <img width="70px" src="uploads/<?= $produto["foto_pet"] ?>">
                        <?php else: ?>
                            <span>Sem imagem</span>
                            <?php endif; ?>
                        </td>
                          
                        <td><?php echo htmlspecialchars($produto["nome_pet"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["raca"]); ?></td>
                        <td> <?php echo number_format($produto["idade_pet"]); ?></td>
                       
                        <td>
                            <a href="editar.php?id_pet=<?php echo $produto["id_pet"]; ?>">
                                Editar
                            </a>
                            <a href="excluir.php?id_pet=<?php echo $produto["id_pet"]; ?>"
                            onclick="return confirm('Deseja mesmo excluir esse produto?')"  >
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar_pet.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>