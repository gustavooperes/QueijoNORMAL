<?php
include "../BANCO/conexao.php";
include "../BANCO/SISTEMA/verificaC.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../LAYOUT/style.css">
</head>

<body style="background-color: #fff0e1;">
    <nav>
        <?php include '../LAYOUT/menu.html'; ?>
    </nav>

    <div class="container d-f   lex justify-content-center" class style="padding-top: 80px; padding-bottom: 80px; display: flex; justify-content: center; align-items: center;">
        <form method="POST" action="../BANCO/METODOS/valida_produto.php" class="border p-4 shadow rounded-5 bg-light" style="width: 750px;">
            <h2 class="text-center mb-4">Cadastro de Produto</h2>

            <div class="mb-3">
                <label for="txtNomeProduto" class="form-label">Nome do Produto</label>
                <input type="text" name="txtNomeProduto" class="form-control" id="txtNomeProduto" required>
            </div>

            <div class="mb-3">
                <label for="txtCategoria" class="form-label">Categoria</label>
                <select name="txtCategoria" class="form-select">
                    <option value="queijo">Queijo</option>
                    <option value="vinho">Vinho</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="txtValidade" class="form-label">Validade</label>
                <input type="date" name="txtValidade" class="form-control" id="txtValidade" required>
            </div>

            <div class="mb-3">
                <label for="txtPreco" class="form-label">Preço do Produto</label>
                <input type="number" name="txtPreco" class="form-control" id="txtPreco" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="txtQtdMinima" class="form-label">Quantidade Mínima</label>
                <input type="number" name="txtQtdMinima" class="form-control" id="txtQtdMinima" required>
            </div>

            <div class="mb-3">
                <label for="txtQtdEstoque" class="form-label">Quantidade em Estoque</label>
                <input type="number" name="txtQtdEstoque" class="form-control" id="txtQtdEstoque" required>
            </div>

            <button type="submit" class="btn btn-danger w-50 d-block mx-auto mt-4" id="cadSUBMIT" style="color: white;">Cadastrar Produto</button>
        </form>
    </div>

    <style>
  .dark-mode {
    background-color: #121212 !important;
    color: #e0e0e0 !important;
  }

  .dark-mode .card,
  .dark-mode .login-card {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
    border-color: #444 !important;
  }

  .dark-mode .navbar {
    background-color: #78100d !important;
  }

  .dark-mode .btn-danger {
    background-color: #a03d39 !important;
    border-color: #a03d39 !important;
    color: #fff !important;
  }

  .dark-mode .btn-warning {
    background-color: #b58b2a !important;
    border-color: #b58b2a !important;
    color: #fff !important;
  }

    #btn-darkmode {
  color: #fff !important;
  border: none;
}

  .dark-mode input,
  .dark-mode select {
    background-color: #2a2a2a !important;
    color: #e0e0e0 !important;
    border: 1px solid #555 !important;
  }

  .dark-mode ::placeholder {
    color: #e0e0e0 !important;
  }

  body, .card, .navbar, input, select, .btn {
    transition: all 0.5s ease;
  }

.dark-mode .card,
.dark-mode .login-card,
.dark-mode form {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
    border: 1px solid #444 !important;
}

.dark-mode input,
.dark-mode select {
    background-color: #2a2a2a !important;
    color: #e0e0e0 !important;
    border: 1px solid #555 !important;
}

.dark-mode input::placeholder {
    color: #bfbfbf !important;
}

</style>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="../BANCO/SISTEMA/antifalhas100.js"></script>

    <script>
  if (localStorage.getItem("dark-mode") === "on") {
    document.body.classList.add("dark-mode");
  }

  const btn = document.getElementById("btn-darkmode");

  if (btn) {
    btn.addEventListener("click", function () {
      document.body.classList.toggle("dark-mode");

      if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("dark-mode", "on");
      } else {
        localStorage.setItem("dark-mode", "off");
      }
    });
  }
</script>

</body>

</html>