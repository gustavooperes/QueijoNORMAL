<?php
include "../BANCO/conexao.php";
include "../BANCO/SISTEMA/verificaC.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../LAYOUT/style.css">
</head>

<body style="background-color: #fff0e1;">

    <nav>
        <?php include '../LAYOUT/menu.html'; ?>
    </nav>

    <main class="container-fluid">
        <div class="row py-4 g-3">
            <div class="col-md-3">
                <h4>Filtros</h4>

                <form method="GET" action="">
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoria</label>
                        <select name="categoria" class="form-select">
                            <option value="">Todos</option>
                            <option value="queijo" <?= (isset($_GET['categoria']) && $_GET['categoria'] == 'queijo') ? 'selected' : '' ?>>Queijo</option>
                            <option value="vinho" <?= (isset($_GET['categoria']) && $_GET['categoria'] == 'vinho') ? 'selected' : '' ?>>Vinho</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="preco" class="form-label">Preço Máximo</label>
                        <input type="number" name="preco" class="form-control" placeholder="R$" step="0.01" value="<?= isset($_GET['preco']) ? $_GET['preco'] : '' ?>">
                    </div>

                    <button class="btn btn-danger w-100" type="submit">Aplicar Filtros</button>
                </form>

                <h4 class="mt-4">Buscar</h4>
                <div class="container mt-4 d-flex">
                    <form class="d-flex" method="GET" action="" style="max-width: 500px; width: 100%;">
                        <input class="form-control me-2" type="search" name="busca" placeholder="Buscar produto..." aria-label="Buscar"
                            value="<?php if (isset($_GET['busca'])) {
                                        echo $_GET['busca'];
                                    } else {
                                        echo '';
                                    } ?>">
                        <button class="btn btn-danger" type="submit">Buscar</button>
                        <a href="./ver_produto.php" class="btn btn-secondary ms-2">Resetar</a>
                    </form>
                </div>


            </div>

            <div class="col-md-9">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                    <?php
                    $sql = "SELECT * FROM produtos_tb WHERE 1=1";

                    if (isset($_GET['busca']) && $_GET['busca'] != '') {
                        $busca = $conexao->real_escape_string($_GET['busca']);
                        $sql .= " AND nome LIKE '%$busca%'";
                    }

                    if (isset($_GET['categoria']) && $_GET['categoria'] != '') {
                        $categoria = $conexao->real_escape_string($_GET['categoria']);
                        $sql .= " AND categoria='$categoria'";
                    }
                    if (isset($_GET['preco']) && $_GET['preco'] != '') {
                        $preco = floatval($_GET['preco']);
                        $sql .= " AND preco <= $preco";
                    }

                    $resultado = $conexao->query($sql);

                    if ($resultado->num_rows > 0) {
                        while ($linha = $resultado->fetch_assoc()) {
                            echo "
                            <div class='col'>
                                <div class='card h-100 p-3'>
                                    <h5 class='card-title'>{$linha['nome']}</h5>
                                    <p class='card-text'>Categoria: {$linha['categoria']}</p>
                                    <p class='card-text'>Validade: {$linha['validade']}</p>
                                    <p class='card-text'>Preço: R$ {$linha['preco']}</p>
                                    <p class='card-text'>Estoque: {$linha['qnt_estoque']}</p>
                                    <p class='card-text'>Qtd Mínima: {$linha['qnt_minima']}</p>
                                    <a href='../PAGINAS/editar_produto.php?id={$linha['id_produto']}' class='btn btn-warning mt-2'>Alterar</a>
                                    <a href='../BANCO/METODOS/excluir_produto.php?id={$linha['id_produto']}' class='btn btn-danger mt-2'>Excluir</a>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<p class='text-center mt-4'>Nenhum produto cadastrado ainda.</p>";
                    }
                    ?>
                </div>
            </div>

        </div>
    </main>

</body>

</html>