class App {
  constructor() {
    this.estoque = new Estoque();
    this.init();
  }

  init() {
    console.log("App inicializado - acesso livre");
  }

  async carregarProdutosParaSelecao() {
    try {
      const produtos = await this.estoque.carregarProdutos();
      this.preencherSelectProdutos(produtos);
    } catch (error) {
      console.error("Erro ao carregar produtos:", error);
      document.getElementById("selectProduto").innerHTML =
        '<option value="">Erro ao carregar produtos</option>';
    }
  }

  async carregarProdutosParaLista() {
    try {
      const produtos = await this.estoque.carregarProdutos();
      this.exibirListaProdutos(produtos);
    } catch (error) {
      console.error("Erro ao carregar lista:", error);
      document.getElementById("listaProdutos").innerHTML =
        '<div class="text-center text-danger">Erro ao carregar produtos</div>';
    }
  }

  preencherSelectProdutos(produtos) {
    const select = document.getElementById("selectProduto");
    if (!select) return;

    select.innerHTML = '<option value="">Selecione um produto...</option>';
    produtos.forEach((produto) => {
      const option = document.createElement("option");
      option.value = produto.id_produto;
      option.textContent = `${produto.nome} (Estoque: ${produto.qnt_estoque})`;
      select.appendChild(option);
    });
  }

  exibirListaProdutos(produtos) {
    const container = document.getElementById("listaProdutos");
    if (!container) return;

    if (produtos.length === 0) {
      container.innerHTML =
        '<div class="text-center text-muted">Nenhum produto em estoque</div>';
      return;
    }

    container.innerHTML = produtos
      .map(
        (produto) => `
            <div class="card mb-2 ${produto.qnt_estoque < produto.qnt_minima
            ? "border-danger"
            : "border-success"
          }">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${produto.nome}</strong>
                            <br>
                            <small class="text-muted">Estoque: ${produto.qnt_estoque
          } | Mín: ${produto.qnt_minima}</small>
                        </div>
                        <span class="badge ${produto.qnt_estoque < produto.qnt_minima
            ? "bg-danger"
            : "bg-success"
          }">
                            ${produto.qnt_estoque < produto.qnt_minima
            ? "BAIXO"
            : "OK"
          }
                        </span>
                    </div>
                </div>
            </div>
        `
      )
      .join("");
  }

  async registrarMovimentacao(produtoId, quantidade) {
    // Usuário fixo já que não tem mais login
    return await this.estoque.registrarMovimentacao(
      produtoId,
      quantidade,
      "mobile"
    );
  }

  async registrarAlerta(tipo_alerta, produto_id) {
    try {
      return await this.estoque.registrarAlerta(
        tipo_alerta,
        produto_id
      );
    } catch (error) {
      console.error("Erro em app.registrarAlerta:", error);
      return { success: false, error: error.message };
    }
  }

}

// Inicializar app
const app = new App();
