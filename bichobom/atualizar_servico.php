<?php


include "config/conexao.php";


$id_servico = $_POST["id_servico"];
$nome_servico = $_POST["nome_servico"];
$descricao_servico = $_POST["descricao_servico"];
$data_servico = $_POST["data_servico"];
$preco_servico = $_POST["preco_servico"];



$sql = "UPDATE servico SET 
        nome_servico = '$nome_servico',
        descricao_servico = '$descricao_servico',
        data_servico = '$data_servico',
        preco_servico = '$preco_servico'
        WHERE id_servico = $id_servico";

if ($conexao->query($sql)) {
    echo "Serviço atualizado com sucesso!";
}else {
    echo "Erro ao atualizar serviço.";
}
echo "<br><a href='listar_servicos.php'>Voltar para a lista</a>";
?>