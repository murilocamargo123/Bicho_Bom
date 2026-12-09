<?php


include "config/conexao.php";


$id = $_GET["id_servico"];


$sql = "DELETE FROM servico WHERE id_servico = $id";

if ($conexao->query($sql)) {
    echo "Serviço excluído com sucesso!";
} else {
    echo "Erro ao excluir o serviço!";
}


echo "<br><a href='listar_servicos.php'>Voltar para a lista</a>";

?>