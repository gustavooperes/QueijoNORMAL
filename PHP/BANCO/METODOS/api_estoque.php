<?php
include "../conexao.php";

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$data = json_decode(file_get_contents('php://input'), true);
$produtoId = intval($data['produtoId'] ?? 0);
$quantidade = intval($data['quantidade'] ?? 0);
$usuario = $data['usuario'] ?? 'mobile';

if ($produtoId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID do produto inválido']);
    exit;
}

// Atualiza estoque
$stmt = $conexao->prepare("UPDATE produtos_tb SET qnt_estoque = qnt_estoque + ? WHERE id_produto = ?");
$stmt->bind_param("ii", $quantidade, $produtoId);

if ($stmt->execute()) {
    // Registra na movimentação
    $produto_result = $conexao->query("SELECT nome FROM produtos_tb WHERE id_produto = $produtoId");
    $produto_nome = $produto_result->fetch_assoc()['nome'];
    
    $tipo = $quantidade > 0 ? 'ENTRADA' : 'SAIDA';
    $mov_stmt = $conexao->prepare("INSERT INTO movimentacao_tb (nome_produto, quantidade, tipo_movimentacao, data_movimentacao, responsavel) VALUES (?, ABS(?), ?, CURDATE(), ?)");
    $mov_stmt->bind_param("sdss", $produto_nome, $quantidade, $tipo, $usuario);
    $mov_stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Estoque atualizado com sucesso']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erro ao atualizar estoque: ' . $stmt->error]);
}

$stmt->close();
$conexao->close();
?>