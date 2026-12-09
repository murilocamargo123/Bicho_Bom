<?php

include "config/conexao.php";

$id_servico = $_GET["id_servico"];

$sql = "SELECT * FROM servico WHERE id_servico = $id_servico";

$resultado = $conexao->query($sql);

$servico = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Serviço | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <p class="subtitulo">Editar Serviço</p>

        <div class="formulario">

            <h2>Alterar Serviço</h2>
            <form action="atualizar_servico.php" method="POST">

                <input type="hidden" name="id_servico"
                       value="<?php echo $servico["id_servico"]; ?>">
                <label for="nome_servico">Nome do serviço:</label>
                <input type="text" id="nome_servico" name="nome_servico"
                       value="<?php echo htmlspecialchars($servico["nome_servico"]); ?>"
                       required>

                <label for="descricao_servico">Descrição:</label>
                <input type="text" id="descricao_servico" name="descricao_servico"
                       value="<?php echo htmlspecialchars($servico["descricao_servico"]); ?>"
                       required>

                <label for="data_servico">Data:</label>
                <input type="date" id="data_servico" name="data_servico"
                       value="<?php echo htmlspecialchars($servico["data_servico"]); ?>"
                       required>
            
                <label for="preco_servico">Preço:</label>
                <input type="number" id="preco_servico" name="preco_servico"
                       min="0" step="0.01"
                       value="<?php echo htmlspecialchars($servico["preco_servico"]); ?>"
                       required>



                </select>


               

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>