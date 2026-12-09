<?php

include "config/conexao.php";

$id_pet = $_POST["id_pet"];
$nome_pet = $_POST["nome_pet"];
$raca_pet = $_POST["raca_pet"];
$idade_pet = $_POST["idade_pet"];
$nomeImagem = null;

if (isset($_FILES['foto_pet']) && $_FILES['foto_pet']['error'] === UPLOAD_ERR_OK) {
    
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extensao =   strtolower(pathinfo($_FILES['foto_pet']['name'], PATHINFO_EXTENSION));                                   
    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido.
        Use JPG, JPEG, PNG ou WEBP.");
    }

    if ($_FILES['foto_pet']['size'] > 2 * 1024 * 1024) {
        die("Imagem muito grande.");
    }
     
    $nomeImagem = uniqid("produto_") . '.' . $extensao;
    move_uploaded_file($_FILES['foto_pet']['tmp_name'], 'uploads/' . $nomeImagem);
}
$sql = "INSERT INTO pets(nome_pet, raca, idade_pet, foto_pet)
        VALUES('$nome_pet','$raca_pet','$idade_pet','$nomeImagem')";

if ($conexao->query($sql)) {
    echo "Produto cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o produto!";
}

echo "<br><a href='cadastrar_pet.html'>Voltar</a>";