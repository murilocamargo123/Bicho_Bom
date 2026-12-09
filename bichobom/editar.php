<?php

include "config/conexao.php";

$id_pet = $_GET["id_pet"];

$sql = "SELECT * FROM pets WHERE id_pet = $id_pet";

$resultado = $conexao->query($sql);

$pet = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto | Estoque Fácil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <p class="subtitulo">Editar Pet</p>

        <div class="formulario">

            <h2>Alterar Pet</h2>
            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id_pet"
                       value="<?php echo $pet["id_pet"]; ?>">
                <label for="nome_pet">Nome do pet:</label>
                <input type="text" id="nome_pet" name="nome_pet"
                       value="<?php echo htmlspecialchars($pet["nome_pet"]); ?>"
                       required>

                <label for="raca">Raça:</label>

                <input type="text" id="raca" name="raca"
                       value="<?php echo htmlspecialchars($pet["raca"]); ?>"
                       required>

                    

                </select>

                <label for="idade_pet">Idade:</label>

                <input type="number" id="idade_pet" name="idade_pet"
                       min="1" step="1"
                       value="<?php echo $pet["idade_pet"]; ?>"
                       required>

               

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>