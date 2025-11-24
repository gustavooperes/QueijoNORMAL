<?php
include "../conexao.php";

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!is_numeric($id)) {
        die("ID inválido.");
    }

    $stmt = $conexao->prepare("DELETE FROM produtos_tb WHERE id_produto = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../../PAGINAS/ver_produto.php");
        exit();
    } else {
        echo "Erro ao excluir produto: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Produto não encontrado.";
}

$conexao->close();
