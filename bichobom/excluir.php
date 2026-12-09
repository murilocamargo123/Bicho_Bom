<?php


include "config/conexao.php";


$id = $_GET["id_pet"];


$sql = "DELETE FROM pets WHERE id_pet = $id";

if ($conexao->query($sql)) {
    echo "Produto excluído com sucesso!";
} else {
    echo "Erro ao excluir o produto!";
}


echo "<br><a href='listar.php'>Voltar para a lista</a>";


?>