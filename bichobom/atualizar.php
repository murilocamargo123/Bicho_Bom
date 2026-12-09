<?php


include "config/conexao.php";


$id_pet = $_POST["id_pet"];
$nome_pet = $_POST["nome_pet"];
$raca = $_POST["raca"];
$idade_pet = $_POST["idade_pet"];




$sql = "UPDATE pets SET 
        nome_pet = '$nome_pet',
        raca = '$raca',
        idade_pet = '$idade_pet'
        WHERE id_pet = $id_pet";


if ($conexao->query($sql)) {
    echo "Produto atualizado com succeso!";
}else {
    echo "Erro ao atualizar produto.";
}
echo "<br><a href='listar.php'>Voltar para a lista</a>";
?>