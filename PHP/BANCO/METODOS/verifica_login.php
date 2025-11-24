<?php
include "../conexao.php";

session_start();

$nome = $_POST['txtLogin'];
$senha = $_POST['txtSenha'];


$stmt = $conexao->prepare("SELECT * FROM funcionarios_tb WHERE nome = ? AND senha = ?");
$stmt->bind_param("ss", $nome, $senha);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $_SESSION['usuario'] = $usuario;

    header("Location: ../../PAGINAS/ver_produto.php");
    exit();
} else {
    header("Location: ../../../index.php");
    echo "<script> console.log('NUM FOI DESSA VEZ'); </script>";
    exit();
}
