<?php
include "../conexao.php";

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$sql = "SELECT id_produto, nome, categoria, qnt_estoque, qnt_minima, preco, validade 
        FROM produtos_tb 
        WHERE qnt_estoque IS NOT NULL 
        ORDER BY nome";

$result = $conexao->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao buscar produtos: ' . $conexao->error]);
    exit;
}

$produtos = [];
while($row = $result->fetch_assoc()) {
    $produtos[] = $row;
}

echo json_encode($produtos);
$conexao->close();
?>