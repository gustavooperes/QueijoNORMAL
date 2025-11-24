class Estoque {
  constructor() {
    this.apiBase = "../PHP/BANCO/METODOS/";
  }
  async carregarProdutos() {
    try {
      const response = await fetch(this.apiBase + "api_produtos.php");
      if (!response.ok) throw new Error("Erro ao carregar produtos");
      return await response.json();
    } catch (error) {
      console.error("Erro:", error);
      throw error;
    }
  }

  async registrarAlerta(tipo_alerta, produto_id, periodo) {
    try {
      const hora = new Date();
      const periodo = `${hora.getFullYear()}-${(hora.getMonth() + 1).toString().padStart(2, '0')}-${hora.getDate().toString().padStart(2, '0')} ${hora.getHours().toString().padStart(2, '0')}:${hora.getMinutes().toString().padStart(2, '0')}`;

      console.log('Periodo enviado:', periodo);

      const response = await fetch(this.apiBase + 'api_prodBanco.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          periodo: periodo,
          tipo_alerta: tipo_alerta,
          produto_id: parseInt(produto_id)
        }),
      });

      const textResponse = await response.text();
      console.log('Resposta bruta do servidor:', textResponse);

      const resultado = JSON.parse(textResponse);

      if (!response.ok) {
        throw new Error('Erro na requisição');
      }

      return resultado;

    } catch (error) {
      console.error('Erro ao registrar alerta:', error);
      console.error('Resposta que causou o erro:', textResponse);
      return { success: false, error: error.message };
    }
  }

  async registrarMovimentacao(produtoId, quantidade, usuario = "mobile") {
    try {
      const response = await fetch(this.apiBase + "api_estoque.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          produtoId: produtoId,
          quantidade: quantidade,
          usuario: usuario
        }),
      });

      const textResponse = await response.text();
      console.log('Resposta bruta do servidor:', textResponse);

      const resultado = JSON.parse(textResponse);

      if (!response.ok) {
        throw new Error('Erro na requisição');
      }

      return resultado;

    } catch (error) {
      console.error("Erro:", error);
      return { success: false, error: "Erro de conexão" };
    }
  }
}
