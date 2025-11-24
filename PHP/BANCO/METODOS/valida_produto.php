<?php
include "../conexao.php";

$nomeProduto = $_POST["txtNomeProduto"];
$categoria = $_POST["txtCategoria"];
$validade = $_POST["txtValidade"];
$preco = $_POST["txtPreco"];
$qtdMinima = $_POST["txtQtdMinima"];
$qtdEstoque = $_POST["txtQtdEstoque"];

# STATEMENTS
$stmt = $conexao->prepare("SELECT * FROM produtos_tb WHERE nome = ? AND validade = ? AND preco = ?");
$stmt->bind_param("ssd", $nomeProduto, $validade, $preco);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt_update = $conexao->prepare("UPDATE produtos_tb SET qnt_estoque = qnt_estoque + ? WHERE nome = ? AND validade = ? AND preco = ?");
    $stmt_update->bind_param("dssd", $qtdEstoque, $nomeProduto, $validade, $preco);
    $stmt_update->execute();
    $stmt_update->close();
} else {

    $stmt_insert = $conexao->prepare("INSERT INTO produtos_tb (nome, categoria, validade, preco, qnt_minima, qnt_estoque) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("sssdii", $nomeProduto, $categoria, $validade, $preco, $qtdMinima, $qtdEstoque);
    $stmt_insert->execute();
    $stmt_insert->close();
}

$stmt->close();
$conexao->close();

header("Location: ../../PAGINAS/ver_produto.php");
exit();
