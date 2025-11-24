<?php
// Função principal de verificação de alertas
function verificarAlertas($pdo, $margemEstoque = 20, $diasValidade = 7)
{
    // Verifica estoque (abaixo e próximo do mínimo)
    $sqlEstoque = "SELECT id_produto, nome, qnt_estoque, qnt_minima,
                          CASE 
                              WHEN qnt_estoque < qnt_minima THEN 'abaixo_minimo'
                              WHEN qnt_estoque <= (qnt_minima * (1 + ? / 100)) THEN 'proximo_minimo'
                              ELSE 'normal'
                          END as status_estoque
                   FROM produtos_tb
                   WHERE (qnt_estoque < qnt_minima 
                          OR qnt_estoque <= (qnt_minima * (1 + ? / 100)))
                   AND ativo = 1";

    $stmtEstoque = $pdo->prepare($sqlEstoque);
    $stmtEstoque->execute([$margemEstoque, $margemEstoque]);
    $produtosEstoque = $stmtEstoque->fetchAll(PDO::FETCH_ASSOC);

    // Verifica validade (vencidos e próximos)
    $sqlValidade = "SELECT id_produto, nome, data_validade, qnt_estoque,
                           CASE 
                               WHEN data_validade < CURDATE() THEN 'vencido'
                               WHEN data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY) THEN 'proximo_vencimento'
                               ELSE 'valido'
                           END as status_validade
                    FROM produtos_tb
                    WHERE data_validade IS NOT NULL 
                    AND (data_validade < CURDATE() 
                         OR data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY))
                    AND ativo = 1";

    $stmtValidade = $pdo->prepare($sqlValidade);
    $stmtValidade->execute([$diasValidade, $diasValidade]);
    $produtosValidade = $stmtValidade->fetchAll(PDO::FETCH_ASSOC);

    $alertas = [];

    // Processa alertas de estoque
    foreach ($produtosEstoque as $produto) {
        $diferenca = $produto['qnt_estoque'] - $produto['qnt_minima'];

        if ($produto['status_estoque'] === 'abaixo_minimo') {
            $alertas[] = [
                'tipo' => 'danger',
                'mensagem' => "🚨 <strong>{$produto['nome']}</strong> - Estoque ABAIXO do mínimo! (Estoque: {$produto['qnt_estoque']} | Mínimo: {$produto['qnt_minima']})",
                'prioridade' => 1
            ];
        } elseif ($produto['status_estoque'] === 'proximo_minimo') {
            $alertas[] = [
                'tipo' => 'warning',
                'mensagem' => "⚠️ <strong>{$produto['nome']}</strong> - Estoque próximo do mínimo! (Estoque: {$produto['qnt_estoque']} | Mínimo: {$produto['qnt_minima']} | Margem: +{$diferenca})",
                'prioridade' => 2
            ];
        }
    }

    // Processa alertas de validade
    foreach ($produtosValidade as $produto) {
        $dataFormatada = date('d/m/Y', strtotime($produto['data_validade']));
        $diasRestantes = floor((strtotime($produto['data_validade']) - time()) / (60 * 60 * 24));

        if ($produto['status_validade'] === 'vencido') {
            $alertas[] = [
                'tipo' => 'danger',
                'mensagem' => "❌ <strong>{$produto['nome']}</strong> - PRODUTO VENCIDO! (Venceu em: {$dataFormatada})",
                'prioridade' => 1
            ];
        } elseif ($produto['status_validade'] === 'proximo_vencimento') {
            $alertas[] = [
                'tipo' => 'info',
                'mensagem' => "📅 <strong>{$produto['nome']}</strong> - Validade próxima! (Vence em: {$dataFormatada} | Dias restantes: {$diasRestantes})",
                'prioridade' => 3
            ];
        }
    }

    // Ordena por prioridade
    usort($alertas, function ($a, $b) {
        return $a['prioridade'] - $b['prioridade'];
    });

    return $alertas;
}

// Função para exibir os alertas
function exibirAlertasAutomaticos($pdo)
{
    // Verifica se $pdo é válido
    if (!$pdo || !($pdo instanceof PDO)) {
        return "
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
            ❌ <strong>Erro de conexão!</strong> Não foi possível conectar ao banco de dados.
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    }

    $alertas = verificarAlertas($pdo);

    if (empty($alertas)) {
        return "
        <div class='alert alert-success alert-dismissible fade show' role='alert'>
            ✅ <strong>Tudo em ordem!</strong> Não há alertas críticos de estoque ou validade.
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    }

    $html = '';
    $contadores = ['critico' => 0, 'alerta' => 0, 'info' => 0];

    foreach ($alertas as $alerta) {
        $contadores[$alerta['tipo'] === 'danger' ? 'critico' : ($alerta['tipo'] === 'warning' ? 'alerta' : 'info')]++;
        $html .= "
        <div class='alert alert-{$alerta['tipo']} alert-dismissible fade show' role='alert'>
            {$alerta['mensagem']}
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    }

    // Resumo no topo
    $resumo = "
    <div class='alert alert-light border alert-dismissible fade show' role='alert'>
        <strong>📊 Resumo de Alertas:</strong>
        " . ($contadores['critico'] > 0 ? "<span class='badge bg-danger ms-2'>{$contadores['critico']} Crítico</span>" : "") . "
        " . ($contadores['alerta'] > 0 ? "<span class='badge bg-warning ms-2'>{$contadores['alerta']} Alerta</span>" : "") . "
        " . ($contadores['info'] > 0 ? "<span class='badge bg-info ms-2'>{$contadores['info']} Informativo</span>" : "") . "
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>";

    return $resumo . $html;
}

// Função que detecta automaticamente a conexão
function exibirAlertasCompleto()
{
    // Inclui o arquivo de conexão

    // Tenta encontrar a variável de conexão PDO
    if (isset($pdo) && $pdo instanceof PDO) {
        return exibirAlertasAutomaticos($pdo);
    } elseif (isset($conexao) && $conexao instanceof PDO) {
        return exibirAlertasAutomaticos($conexao);
    } elseif (isset($db) && $db instanceof PDO) {
        return exibirAlertasAutomaticos($db);
    } else {
        // Se não encontrar, tenta criar uma conexão
        try {
            $host = 'localhost';
            $dbname = 'queijaria_db'; // ajuste para seu banco
            $username = 'root'; // ajuste para seu usuário
            $password = ''; // ajuste para sua senha

            $pdo_temp = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo_temp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return exibirAlertasAutomaticos($pdo_temp);
        } catch (PDOException $e) {
            return "
            <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                ❌ <strong>Erro de conexão!</strong> Não foi possível conectar ao banco de dados: " . $e->getMessage() . "
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        }
    }
}
