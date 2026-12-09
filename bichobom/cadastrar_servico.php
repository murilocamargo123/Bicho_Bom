<?php

include "config/conexao.php";

$id_servico = $_POST["id_servico"];
$nome_servico = $_POST["nome_servico"];
$descricao_servico = $_POST["descricao_servico"];
$data_servico = $_POST["data_servico"];
$preco_servico = $_POST["preco_servico"];


$sql = "INSERT INTO servico(nome_servico, descricao_servico, data_servico, preco_servico)
        VALUES('$nome_servico','$descricao_servico','$data_servico','$preco_servico')";

if ($conexao->query($sql)) {
    echo "Serviço cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o serviço!";
}

echo "<br><a href='cadastrar_servico.html'>Voltar</a>";