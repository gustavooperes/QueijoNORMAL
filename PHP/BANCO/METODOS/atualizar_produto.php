<?php
include "../conexao.php";

$campos_obrigatorios = ['id_produto', 'nome', 'categoria', 'validade', 'preco', 'qnt_minima', 'qnt_estoque'];
foreach ($campos_obrigatorios as $campo) {
    if (!isset($_POST[$campo])) {
        die("Campo '$campo' não foi enviado.");
    }
}

$id = filter_var($_POST['id_produto'], FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    die("ID inválido.");
}

$nome = trim($_POST['nome']);
$categoria = trim($_POST['categoria']);
$validade = $_POST['validade'];
$preco = filter_var($_POST['preco'], FILTER_VALIDATE_FLOAT);
$qnt_minima = filter_var($_POST['qnt_minima'], FILTER_VALIDATE_INT);
$qnt_estoque = filter_var($_POST['qnt_estoque'], FILTER_VALIDATE_INT);

if (empty($nome)) {
    die("Nome do produto é obrigatório.");
}

if (empty($categoria)) {
    die("Categoria é obrigatória.");
}

if (!strtotime($validade)) {
    die("Data de validade inválida.");
}

if ($preco === false || $preco < 0) {
    die("Preço inválido.");
}

if ($qnt_minima === false || $qnt_minima < 0) {
    die("Quantidade mínima inválida.");
}

if ($qnt_estoque === false || $qnt_estoque < 0) {
    die("Quantidade em estoque inválida.");
}

$stmt = $conexao->prepare("UPDATE produtos_tb 
                          SET nome=?, categoria=?, validade=?, preco=?, 
                              qnt_minima=?, qnt_estoque=?
                          WHERE id_produto=?");

if (!$stmt) {
    die("Erro na preparação da query: " . $conexao->error);
}

$stmt->bind_param("sssdiii", $nome, $categoria, $validade, $preco, $qnt_minima, $qnt_estoque, $id);

if ($stmt->execute()) {
    header("Location: ../../PAGINAS/ver_produto.php");
    exit();
} else {
    echo "Erro ao atualizar: " . $stmt->error;
}

$stmt->close();
$conexao->close();
