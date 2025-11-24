<?php
include "../conexao.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
error_log("Dados recebidos: " . print_r($data, true));

$periodo = $data['periodo'] ?? null;
$tipo = $data['tipo_alerta'] ?? null;
$id_produto = $data['produto_id'] ?? null;

if ($periodo === null || $tipo === null || $id_produto === null) {
    http_response_code(400);
    echo json_encode([
        "error" => "Dados incompletos enviados para o servidor"
    ]);
    exit;
}

$check_sql = $conexao->prepare("SELECT * FROM relatorios_tb WHERE tipo = ? AND id_produto = ?");
$check_sql->bind_param("si", $tipo, $id_produto);
$check_sql->execute();
$check_result = $check_sql->get_result();

if ($check_result->num_rows > 0) {
    $check_sql->close();
    echo json_encode([
        "status" => "duplicado",
        "message" => "Relatório já existe no banco de dados"
    ]);
    exit;
}
$check_sql->close();

$sql = $conexao->prepare("INSERT INTO relatorios_tb (periodo, tipo, id_produto) VALUES (?, ?, ?)");
$sql->bind_param("ssi", $periodo, $tipo, $id_produto);

if (!$sql->execute()) {
    http_response_code(500);
    echo json_encode([
        'error' => "Erro ao inserir Relatórios: " . $sql->error
    ]);
    exit;
}

$sql->close();
$conexao->close();

echo json_encode([
    "status" => "ok",
    "message" => "Relatório registrado com sucesso"
]);
