<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

//Recebe o ID do produto a ser excluído
$id = $_GET["id"] ?? '';

if ($id == "") {
    echo "Selecione um produto!<br>";
    echo "<br>";
    echo "<a href='listar.php'>Ver Usuários</a>";
    exit;
}

$sql = "UPDATE EstoqueON_Produtos SET ativo = 0 WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();



header("Location: listar.php");
