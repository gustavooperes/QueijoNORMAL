<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="./PHP/LAYOUT/queijo.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body {
            background-color: #fff0e1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-container {
            max-width: 400px;
            width: 100%;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .btn-login {
            background-color: #d40000;
            color: white;
            border: none;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background-color: #b30000;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(212, 0, 0, 0.3);
        }

        .form-control:focus {
            border-color: #d40000;
            box-shadow: 0 0 0 0.25rem rgba(212, 0, 0, 0.25);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo {
            width: 80px;
            height: 80px;
            background-color: #d40000;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .footer-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .footer-links a {
            color: #6c757d;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #d40000;
        }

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
    </style>
</head>

<body>
  <div style="position: absolute; top: 20px; right: 20px; z-index: 999;">
        <a id="btn-darkmode" class="btn btn-dark text-white">Modo Escuro</a>
  </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4 login-container">
                <div class="login-card p-4">
                    <div class="logo-container">
                        <div class="logo"><img src="./PHP/LAYOUT/queijo.png" alt="Logo" height="100" width="100"></div>
                    </div>

                    <h2 class="text-center mb-4">Acesso</h2>

                    <form method="POST" action="./PHP/BANCO/METODOS/verifica_login.php">
                        <div class="mb-3">
                            <label for="txtLogin" class="form-label">Login</label>
                            <input type="text" name="txtLogin" class="form-control" id="txtLogin" required>
                        </div>

                        <div class="mb-3">
                            <label for="txtSenha" class="form-label">Senha</label>
                            <input type="password" name="txtSenha" class="form-control" id="txtSenha" required>
                        </div>


                        <button type="submit" class="btn btn-login btn-danger w-100 py-2">Entrar</button>

                        <?php
                        if (isset($_GET['erro'])) {
                            echo "<p class='alert alert-danger text-center mt-3'>Login e/ou senha incorretos</p>";
                        }
                        ?>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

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