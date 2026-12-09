<?php


include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM servico
        WHERE nome_servico LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>
        <p class="subtitulo">Serviços cadastrados</p>

        <div class="formulario">

            <h2>Lista de Serviços</h2>
            <form action="listar_servicos.php" method="GET">
                <input type="text" name="pesquisa"
                placeholder="Digite o nome do serviço">
                <button type="submit">Pesquisar</button>
                <a href="listar_servicos.php">Limpar</a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome_Serviço</th>
                    <th>Descrição</th>
                    <th>Data</th>
                    <th>Preço</th>
                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id_servico"]; ?></td>
                        <td><?php echo htmlspecialchars($produto["nome_servico"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["descricao_servico"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["data_servico"]); ?></td>
                        <td><?php echo number_format($produto["preco_servico"], 2, ',', '.'); ?></td>
                        <td>
                            <a href="editar_servico.php?id_servico=<?php echo $produto["id_servico"]; ?>">
                                Editar
                            </a>
                            <a href="excluir_servico.php?id_servico=<?php echo $produto["id_servico"]; ?>"
                            onclick="return confirm('Deseja mesmo excluir esse serviço?')"  >
                                Excluir
                            </a>
                
                        </td>
                        
                       
                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar_servico.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>