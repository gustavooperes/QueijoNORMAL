import mysql.connector
import hashlib
import os
from datetime import datetime

class SistemaQueijaria:
    def __init__(self):
        self.conn = None
        self.funcionario_logado = None
        self.inicializar_conexao()
    
    def inicializar_conexao(self):
        """Inicializa a conexão com o MySQL"""
        try:
            self.conn = mysql.connector.connect(
                host='localhost',
                user='root',  # altere conforme seu usuário
                password='',  # altere conforme sua senha
                database='queijaria_db'  # altere conforme seu banco
            )
            print("Conexão com MySQL estabelecida com sucesso!")
            
            # Verificar se existe funcionário padrão
            self.verificar_funcionario_padrao()
            
        except mysql.connector.Error as e:
            print(f"Erro ao conectar com MySQL: {e}")
            print("Certifique-se de que:")
            print("1. O MySQL está rodando")
            print("2. O banco 'queijaria' existe")
            print("3. As credenciais estão corretas")
            exit(1)
    
    def verificar_funcionario_padrao(self):
        """Verifica se existe funcionário padrão, se não, cria"""
        cursor = self.conn.cursor()
        
        try:
            cursor.execute("SELECT COUNT(*) FROM funcionarios_tb")
            resultado = cursor.fetchone()
            
            if resultado[0] == 0:
                senha_hash = hashlib.md5("admin123".encode()).hexdigest()
                cursor.execute(
                    "INSERT INTO funcionarios_tb (nome, senha) VALUES (%s, %s)",
                    ("Administrador", senha_hash)
                )
                self.conn.commit()
                print("Funcionário padrão criado: admin / admin123")
                
        except mysql.connector.Error as e:
            print(f"Erro ao verificar funcionário padrão: {e}")
        finally:
            cursor.close()
    
    def limpar_tela(self):
        """Limpa a tela do console"""
        os.system('cls' if os.name == 'nt' else 'clear')
    
    def pausar(self):
        """Pausa a execução até o usuário pressionar Enter"""
        input("\nPressione Enter para continuar...")
    
    def hash_senha(self, senha):
        """Gera hash MD5 da senha"""
        return hashlib.md5(senha.encode()).hexdigest()
    
    def login(self):
        """Sistema de login"""
        self.limpar_tela()
        print("=== SISTEMA QUEIJARIA ===")
        print("Login\n")
        
        usuario = input("Nome: ")
        senha = input("Senha: ")
        
        cursor = self.conn.cursor()
        
        try:
            cursor.execute(
                "SELECT id_funcionario, nome FROM funcionarios_tb WHERE nome = %s AND senha = %s",
                (usuario, senha)
            )
            
            resultado = cursor.fetchone()
            
            if resultado:
                self.funcionario_logado = {
                    'id': resultado[0],
                    'nome': resultado[1]
                }
                print(f"\nBem-vindo, {resultado[1]}!")
                return True
            else:
                print("\nErro: Nome ou senha inválidos!")
                self.pausar()
                return False
                
        except mysql.connector.Error as e:
            print(f"Erro no login: {e}")
            return False
        finally:
            cursor.close()
    
    def menu_principal(self):
        """Menu principal do sistema"""
        while True:
            self.limpar_tela()
            print("=== SISTEMA QUEIJARIA ===")
            print(f"Usuário: {self.funcionario_logado['nome']}")
            print("\nMENU PRINCIPAL:")
            print("1. Gerenciar Fornecedores")
            print("2. Gerenciar Produtos")
            print("3. Movimentação de Estoque")
            print("4. Relatórios")
            print("5. Sair")
            
            opcao = input("\nEscolha uma opção: ")
            
            if opcao == '1':
                self.menu_fornecedores()
            elif opcao == '2':
                self.menu_produtos()
            elif opcao == '3':
                self.menu_movimentacao()
            elif opcao == '4':
                self.menu_relatorios()
            elif opcao == '5':
                print("Saindo do sistema...")
                break
            else:
                print("Opção inválida!")
                self.pausar()
    
    def menu_fornecedores(self):
        """Menu de gerenciamento de fornecedores"""
        while True:
            self.limpar_tela()
            print("=== GERENCIAR FORNECEDORES ===")
            print("1. Cadastrar Fornecedor")
            print("2. Listar Fornecedores")
            print("3. Editar Fornecedor")
            print("4. Excluir Fornecedor")
            print("5. Cadastrar Endereço")
            print("6. Voltar")
            
            opcao = input("\nEscolha uma opção: ")
            
            if opcao == '1':
                self.cadastrar_fornecedor()
            elif opcao == '2':
                self.listar_fornecedores()
            elif opcao == '3':
                self.editar_fornecedor()
            elif opcao == '4':
                self.excluir_fornecedor()
            elif opcao == '5':
                self.cadastrar_endereco()
            elif opcao == '6':
                break
            else:
                print("Opção inválida!")
                self.pausar()
    
    def cadastrar_fornecedor(self):
        """Cadastra um novo fornecedor"""
        self.limpar_tela()
        print("=== CADASTRAR FORNECEDOR ===")
        
        nome_fantasia = input("Nome Fantasia: ")
        email = input("E-mail: ")
        cnpj = input("CNPJ: ")
        categoria_produtos = input("Categoria de Produtos: ")
        
        if nome_fantasia and email and cnpj:
            try:
                cursor = self.conn.cursor()
                cursor.execute('''
                    INSERT INTO fornecedores_tb 
                    (nome_fantasia, email, cnpj, categoria_produtos, id_funcionario)
                    VALUES (%s, %s, %s, %s, %s)
                ''', (nome_fantasia, email, cnpj, categoria_produtos, self.funcionario_logado['id']))
                
                self.conn.commit()
                print("\nFornecedor cadastrado com sucesso!")
                print(f"ID do fornecedor: {cursor.lastrowid}")
                
            except mysql.connector.Error as e:
                print(f"\nErro ao cadastrar fornecedor: {e}")
            finally:
                cursor.close()
        else:
            print("\nErro: Nome Fantasia, E-mail e CNPJ são obrigatórios!")
        
        self.pausar()
        
    
    def cadastrar_endereco(self):
        """Cadastra endereço para um fornecedor"""
        self.limpar_tela()
        print("=== CADASTRAR ENDEREÇO ===")
        
        id_fornecedor = input("ID do Fornecedor: ")
        
        if not id_fornecedor.isdigit():
            print("ID inválido!")
            self.pausar()
            return
        
        # Verificar se fornecedor existe
        cursor = self.conn.cursor()
        cursor.execute("SELECT nome_fantasia FROM fornecedores_tb WHERE id_fornecedor = %s", (id_fornecedor,))
        fornecedor = cursor.fetchone()
        
        if not fornecedor:
            print("Fornecedor não encontrado!")
            cursor.close()
            self.pausar()
            return
        
        print(f"\nCadastrando endereço para: {fornecedor[0]}")
        
        estado = input("Estado: ")
        cidade = input("Cidade: ")
        bairro = input("Bairro: ")
        numero = input("Número: ")
        complemento = input("Complemento: ")
        telefone = input("Telefone: ")
        
        try:
            cursor.execute('''
                INSERT INTO enderecos_tb 
                (estado, cidade, bairro, numero, complemento, telefone, id_fornecedor)
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            ''', (estado, cidade, bairro, numero, complemento, telefone, id_fornecedor))
            
            self.conn.commit()
            print("\nEndereço cadastrado com sucesso!")
            
        except mysql.connector.Error as e:
            print(f"\nErro ao cadastrar endereço: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def listar_fornecedores(self):
        """Lista todos os fornecedores com endereços"""
        self.limpar_tela()
        print("=== LISTA DE FORNECEDORES ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT f.id_fornecedor, f.nome_fantasia, f.email, f.cnpj, 
                       f.categoria_produtos, func.nome,
                       e.cidade, e.estado, e.telefone
                FROM fornecedores_tb f
                JOIN funcionarios_tb func ON f.id_funcionario = func.id_funcionario
                LEFT JOIN enderecos_tb e ON f.id_fornecedor = e.id_fornecedor
                ORDER BY f.nome_fantasia
            ''')
            
            fornecedores = cursor.fetchall()
            
            if not fornecedores:
                print("\nNenhum fornecedor cadastrado.")
            else:
                print(f"\n{'ID':<4} {'Nome Fantasia':<20} {'CNPJ':<18} {'Cidade':<15} {'Telefone':<15}")
                print("-" * 80)
                
                for forn in fornecedores:
                    cidade = forn[6] or 'N/A'
                    telefone = forn[8] or 'N/A'
                    print(f"{forn[0]:<4} {forn[1]:<20} {forn[3]:<18} {cidade:<15} {telefone:<15}")
        
        except mysql.connector.Error as e:
            print(f"Erro ao listar fornecedores: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def editar_fornecedor(self):
        """Edita um fornecedor existente"""
        self.limpar_tela()
        print("=== EDITAR FORNECEDOR ===")
        
        id_fornecedor = input("ID do fornecedor a editar: ")
        
        if not id_fornecedor.isdigit():
            print("ID inválido!")
            self.pausar()
            return
        
        cursor = self.conn.cursor()
        try:
            cursor.execute("SELECT * FROM fornecedores_tb WHERE id_fornecedor = %s", (id_fornecedor,))
            fornecedor = cursor.fetchone()
            
            if not fornecedor:
                print("Fornecedor não encontrado!")
                self.pausar()
                return
            
            print(f"\nEditando fornecedor: {fornecedor[1]}")
            print("Deixe em branco para manter o valor atual.\n")
            
            nome_fantasia = input(f"Nome Fantasia [{fornecedor[1]}]: ") or fornecedor[1]
            email = input(f"E-mail [{fornecedor[2]}]: ") or fornecedor[2]
            cnpj = input(f"CNPJ [{fornecedor[3]}]: ") or fornecedor[3]
            categoria_produtos = input(f"Categoria de Produtos [{fornecedor[4] or 'N/A'}]: ") or fornecedor[4]
            
            cursor.execute('''
                UPDATE fornecedores_tb 
                SET nome_fantasia = %s, email = %s, cnpj = %s, categoria_produtos = %s
                WHERE id_fornecedor = %s
            ''', (nome_fantasia, email, cnpj, categoria_produtos, id_fornecedor))
            
            self.conn.commit()
            print("\nFornecedor atualizado com sucesso!")
            
        except mysql.connector.Error as e:
            print(f"\nErro ao atualizar fornecedor: {e}")
        finally:
            cursor.close()
        
        self.pausar()
        
    def excluir_fornecedor(self):
        """Exclui um fornecedor existente com verificação de segurança"""
        self.limpar_tela()
        print("=== EXCLUIR FORNECEDOR ===")
    
        id_fornecedor = input("ID do fornecedor a excluir: ")
    
        if not id_fornecedor.isdigit():
            print("ID inválido!")
            self.pausar()
            return
    
        cursor = self.conn.cursor()
        try:
            # Buscar informações do fornecedor
            cursor.execute('''
                SELECT f.nome_fantasia, f.email, 
                    (SELECT COUNT(*) FROM enderecos_tb e WHERE e.id_fornecedor = f.id_fornecedor) as total_enderecos
                FROM fornecedores_tb f 
                WHERE f.id_fornecedor = %s
            ''', (id_fornecedor,))
        
            fornecedor_info = cursor.fetchone()
        
            if not fornecedor_info:
                print("Fornecedor não encontrado!")
                self.pausar()
                return
        
            nome_fornecedor, email, total_enderecos = fornecedor_info
        
            print(f"\nINFORMAÇÕES DO FORNECEDOR:")
            print(f"Nome: {nome_fornecedor}")
            print(f"E-mail: {email}")
            print(f"Endereços cadastrados: {total_enderecos}")
        
            print(f"\nATENÇÃO: Você está prestes a EXCLUIR PERMANENTEMENTE o fornecedor!")
            print("Esta ação NÃO PODE ser desfeita!")
        
            confirmacao = input("\nDigite 'EXCLUIR' para confirmar: ")
        
            if confirmacao.upper() == 'EXCLUIR':
                # Excluir endereços primeiro (se houver)
                if total_enderecos > 0:
                    cursor.execute("DELETE FROM enderecos_tb WHERE id_fornecedor = %s", (id_fornecedor,))
                    print(f"{total_enderecos} endereço(s) removido(s).")
            
                # Excluir o fornecedor
                cursor.execute("DELETE FROM fornecedores_tb WHERE id_fornecedor = %s", (id_fornecedor,))
                self.conn.commit()
            
                if cursor.rowcount > 0:
                    print(f"\nFornecedor '{nome_fornecedor}' excluído com sucesso!")
                else:
                    print("\nErro: Fornecedor não foi excluído.")
            else:
                print("\nOperação cancelada.")
            
        except mysql.connector.Error as e:
            print(f"\n Erro ao excluir fornecedor: {e}")
            self.conn.rollback()
        finally:
            cursor.close()
    
        self.pausar()
    
    def menu_produtos(self):
        """Menu de gerenciamento de produtos"""
        while True:
            self.limpar_tela()
            print("=== GERENCIAR PRODUTOS ===")
            print("1. Cadastrar Produto")
            print("2. Listar Produtos")
            print("3. Editar Produto")
            print("4. Voltar")
            
            opcao = input("\nEscolha uma opção: ")
            
            if opcao == '1':
                self.cadastrar_produto()
            elif opcao == '2':
                self.listar_produtos()
            elif opcao == '3':
                self.editar_produto()
            elif opcao == '4':
                break
            else:
                print("Opção inválida!")
                self.pausar()
    
    def cadastrar_produto(self):
        """Cadastra um novo produto"""
        self.limpar_tela()
        print("=== CADASTRAR PRODUTO ===")
        
        nome = input("Nome do Produto: ")
        categoria = input("Categoria: ")
        descricao = input("Descrição: ")
        validade = input("Validade (YYYY-MM-DD): ")
        preco = input("Preço: ")
        qnt_minima = input("Quantidade Mínima: ")
        qnt_estoque = input("Quantidade em Estoque: ")
        
        try:
            cursor = self.conn.cursor()
            cursor.execute('''
                INSERT INTO produtos_tb 
                (nome, categoria, descricao, validade, preco, qnt_minima, qnt_estoque)
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            ''', (nome, categoria, descricao, validade, float(preco), int(qnt_minima), int(qnt_estoque)))
            
            self.conn.commit()
            print("\nProduto cadastrado com sucesso!")
            
        except (ValueError, mysql.connector.Error) as e:
            print(f"\nErro ao cadastrar produto: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def listar_produtos(self):
        """Lista todos os produtos"""
        self.limpar_tela()
        print("=== LISTA DE PRODUTOS ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT id_produto, nome, categoria, preco, qnt_estoque, qnt_minima, validade
                FROM produtos_tb 
                ORDER BY categoria, nome
            ''')
            
            produtos = cursor.fetchall()
            
            if not produtos:
                print("\nNenhum produto cadastrado.")
            else:
                print(f"\n{'ID':<4} {'Produto':<20} {'Categoria':<15} {'Preço':<10} {'Estoque':<8} {'Mínimo':<8} {'Validade':<12}")
                print("-" * 90)
                
                for prod in produtos:
                    preco_formatado = f"R$ {prod[3]:.2f}"
                    validade = prod[6].strftime('%d/%m/%Y') if prod[6] else 'N/A'
                    estoque = f"{prod[4]}"
                    if prod[4] < prod[5]:
                        estoque = f"{prod[4]}*"  # Marca estoque abaixo do mínimo
                    
                    print(f"{prod[0]:<4} {prod[1]:<20} {prod[2]:<15} {preco_formatado:<10} {estoque:<8} {prod[5]:<8} {validade:<12}")
                
                print("\n* Estoque abaixo do mínimo")
        
        except mysql.connector.Error as e:
            print(f"Erro ao listar produtos: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def editar_produto(self):
        """Edita um produto existente"""
        self.limpar_tela()
        print("=== EDITAR PRODUTO ===")
        
        id_produto = input("ID do produto a editar: ")
        
        if not id_produto.isdigit():
            print("ID inválido!")
            self.pausar()
            return
        
        cursor = self.conn.cursor()
        try:
            cursor.execute("SELECT * FROM produtos_tb WHERE id_produto = %s", (id_produto,))
            produto = cursor.fetchone()
            
            if not produto:
                print("Produto não encontrado!")
                self.pausar()
                return
            
            print(f"\nEditando produto: {produto[1]}")
            print("Deixe em branco para manter o valor atual.\n")
            
            nome = input(f"Nome [{produto[1]}]: ") or produto[1]
            categoria = input(f"Categoria [{produto[2]}]: ") or produto[2]
            descricao = input(f"Descrição [{produto[3] or 'N/A'}]: ") or produto[3]
            validade = input(f"Validade [{produto[4]}]: ") or produto[4]
            preco = input(f"Preço [{produto[5]}]: ") or produto[5]
            qnt_minima = input(f"Qnt Mínima [{produto[6]}]: ") or produto[6]
            qnt_estoque = input(f"Qnt Estoque [{produto[7]}]: ") or produto[7]
            
            cursor.execute('''
                UPDATE produtos_tb 
                SET nome = %s, categoria = %s, descricao = %s, validade = %s, 
                    preco = %s, qnt_minima = %s, qnt_estoque = %s
                WHERE id_produto = %s
            ''', (nome, categoria, descricao, validade, float(preco), int(qnt_minima), int(qnt_estoque), id_produto))
            
            self.conn.commit()
            print("\nProduto atualizado com sucesso!")
            
        except (ValueError, mysql.connector.Error) as e:
            print(f"\nErro ao atualizar produto: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def menu_movimentacao(self):
        """Menu de movimentação de estoque"""
        while True:
            self.limpar_tela()
            print("=== MOVIMENTAÇÃO DE ESTOQUE ===")
            print("1. Registrar Entrada")
            print("2. Registrar Saída")
            print("3. Histórico de Movimentações")
            print("4. Voltar")
            
            opcao = input("\nEscolha uma opção: ")
            
            if opcao == '1':
                self.registrar_movimentacao('ENTRADA')
            elif opcao == '2':
                self.registrar_movimentacao('SAIDA')
            elif opcao == '3':
                self.historico_movimentacao()
            elif opcao == '4':
                break
            else:
                print("Opção inválida!")
                self.pausar()
    
    def registrar_movimentacao(self, tipo):
        """Registra movimentação de estoque"""
        self.limpar_tela()
        print(f"=== REGISTRAR {tipo} ===")
        
        nome_produto = input("Nome do Produto: ")
        quantidade = input("Quantidade: ")
        data_movimentacao = input("Data (YYYY-MM-DD): ")
        lote = input("Lote (opcional): ")
        observacoes = input("Observações (opcional): ")
        
        try:
            cursor = self.conn.cursor()
            cursor.execute('''
                INSERT INTO movimentacao_tb 
                (nome_produto, quantidade, tipo_movimentacao, data_movimentacao, responsavel, lote, observacoes)
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            ''', (nome_produto, float(quantidade), tipo, data_movimentacao, self.funcionario_logado['nome'], lote, observacoes))
            
            self.conn.commit()
            print(f"\n{tipo} registrada com sucesso!")
            
        except (ValueError, mysql.connector.Error) as e:
            print(f"\nErro ao registrar movimentação: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def historico_movimentacao(self):
        """Mostra histórico de movimentações"""
        self.limpar_tela()
        print("=== HISTÓRICO DE MOVIMENTAÇÕES ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT nome_produto, quantidade, tipo_movimentacao, data_movimentacao, responsavel, lote
                FROM movimentacao_tb 
                ORDER BY data_movimentacao DESC, data_registro DESC
                LIMIT 20
            ''')
            
            movimentacoes = cursor.fetchall()
            
            if not movimentacoes:
                print("\nNenhuma movimentação registrada.")
            else:
                print(f"\n{'Produto':<20} {'Quantidade':<12} {'Tipo':<10} {'Data':<12} {'Responsável':<15} {'Lote':<10}")
                print("-" * 85)
                
                for mov in movimentacoes:
                    data = mov[3].strftime('%d/%m/%Y') if mov[3] else 'N/A'
                    tipo = "ENTRADA" if mov[2] == 'ENTRADA' else "SAÍDA"
                    print(f"{mov[0]:<20} {mov[1]:<12} {tipo:<10} {data:<12} {mov[4]:<15} {mov[5] or 'N/A':<10}")
        
        except mysql.connector.Error as e:
            print(f"Erro ao buscar histórico: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def menu_relatorios(self):
        """Menu de relatórios"""
        while True:
            self.limpar_tela()
            print("=== RELATÓRIOS ===")
            print("1. Relatório de Produtos")
            print("2. Relatório de Fornecedores")
            print("3. Relatório de Movimentações")
            print("4. Relatório Completo")
            print("5. Voltar")
            
            opcao = input("\nEscolha uma opção: ")
            
            if opcao == '1':
                self.relatorio_produtos()
            elif opcao == '2':
                self.relatorio_fornecedores()
            elif opcao == '3':
                self.relatorio_movimentacoes()
            elif opcao == '4':
                self.relatorio_completo()
            elif opcao == '5':
                break
            else:
                print("Opção inválida!")
                self.pausar()
    
    def relatorio_produtos(self):
        """Gera relatório de produtos"""
        self.limpar_tela()
        print("=== RELATÓRIO DE PRODUTOS ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT nome, categoria, preco, qnt_estoque, qnt_minima, validade
                FROM produtos_tb 
                ORDER BY categoria, nome
            ''')
            
            produtos = cursor.fetchall()
            
            if not produtos:
                print("\nNenhum produto cadastrado.")
            else:
                print(f"\n{'Produto':<20} {'Categoria':<15} {'Preço':<10} {'Estoque':<8} {'Mínimo':<8} {'Validade':<12} {'Status':<10}")
                print("-" * 95)
                
                total_valor = 0
                produtos_baixo_estoque = 0
                
                for prod in produtos:
                    preco_formatado = f"R$ {prod[2]:.2f}"
                    validade = prod[5].strftime('%d/%m/%Y') if prod[5] else 'N/A'
                    status = "NORMAL"
                    
                    if prod[3] < prod[4]:
                        status = "BAIXO"
                        produtos_baixo_estoque += 1
                    
                    total_valor += prod[2] * prod[3]
                    print(f"{prod[0]:<20} {prod[1]:<15} {preco_formatado:<10} {prod[3]:<8} {prod[4]:<8} {validade:<12} {status:<10}")
                
                print("-" * 95)
                print(f"Total de produtos: {len(produtos)}")
                print(f"Produtos com estoque baixo: {produtos_baixo_estoque}")
                print(f"Valor total em estoque: R$ {total_valor:.2f}")
        
        except mysql.connector.Error as e:
            print(f"Erro ao gerar relatório: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def relatorio_fornecedores(self):
        """Gera relatório de fornecedores"""
        self.limpar_tela()
        print("=== RELATÓRIO DE FORNECEDORES ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT f.nome_fantasia, f.email, f.cnpj, f.categoria_produtos,
                       e.cidade, e.estado, e.telefone, func.nome
                FROM fornecedores_tb f
                JOIN funcionarios_tb func ON f.id_funcionario = func.id_funcionario
                LEFT JOIN enderecos_tb e ON f.id_fornecedor = e.id_fornecedor
                ORDER BY f.categoria_produtos, f.nome_fantasia
            ''')
            
            fornecedores = cursor.fetchall()
            
            if not fornecedores:
                print("\nNenhum fornecedor cadastrado.")
            else:
                print(f"\n{'Nome':<20} {'CNPJ':<18} {'Categoria':<15} {'Cidade':<15} {'Telefone':<15} {'Cadastrado por':<15}")
                print("-" * 105)
                
                for forn in fornecedores:
                    cidade = forn[4] or 'N/A'
                    telefone = forn[6] or 'N/A'
                    print(f"{forn[0]:<20} {forn[2]:<18} {forn[3] or 'N/A':<15} {cidade:<15} {telefone:<15} {forn[7]:<15}")
        
        except mysql.connector.Error as e:
            print(f"Erro ao gerar relatório: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def relatorio_movimentacoes(self):
        """Gera relatório de movimentações"""
        self.limpar_tela()
        print("=== RELATÓRIO DE MOVIMENTAÇÕES ===")
        
        cursor = self.conn.cursor()
        try:
            cursor.execute('''
                SELECT tipo_movimentacao, COUNT(*), SUM(quantidade)
                FROM movimentacao_tb 
                GROUP BY tipo_movimentacao
            ''')
            
            totais = cursor.fetchall()
            
            cursor.execute('''
                SELECT nome_produto, tipo_movimentacao, quantidade, data_movimentacao, responsavel
                FROM movimentacao_tb 
                WHERE data_movimentacao >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                ORDER BY data_movimentacao DESC
            ''')
            
            recentes = cursor.fetchall()
            
            print("\nTOTAIS POR TIPO:")
            for total in totais:
                tipo = "ENTRADAS" if total[0] == 'ENTRADA' else "SAÍDAS"
                print(f"{tipo}: {total[1]} movimentações, Quantidade: {total[2]}")
            
            print(f"\nÚLTIMAS MOVIMENTAÇÕES (30 dias):")
            if recentes:
                print(f"\n{'Produto':<20} {'Tipo':<10} {'Quantidade':<12} {'Data':<12} {'Responsável':<15}")
                print("-" * 75)
                
                for mov in recentes:
                    data = mov[3].strftime('%d/%m/%Y') if mov[3] else 'N/A'
                    tipo = "ENTRADA" if mov[1] == 'ENTRADA' else "SAÍDA"
                    print(f"{mov[0]:<20} {tipo:<10} {mov[2]:<12} {data:<12} {mov[4]:<15}")
            else:
                print("Nenhuma movimentação recente.")
        
        except mysql.connector.Error as e:
            print(f"Erro ao gerar relatório: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def relatorio_completo(self):
        """Gera relatório completo do sistema"""
        self.limpar_tela()
        print("=== RELATÓRIO COMPLETO DO SISTEMA ===")
        print(f"Data: {datetime.now().strftime('%d/%m/%Y %H:%M:%S')}")
        print(f"Usuário: {self.funcionario_logado['nome']}\n")
        
        cursor = self.conn.cursor()
        try:
            # Estatísticas gerais
            cursor.execute("SELECT COUNT(*) FROM funcionarios_tb")
            total_funcionarios = cursor.fetchone()[0]
            
            cursor.execute("SELECT COUNT(*) FROM fornecedores_tb")
            total_fornecedores = cursor.fetchone()[0]
            
            cursor.execute("SELECT COUNT(*) FROM produtos_tb")
            total_produtos = cursor.fetchone()[0]
            
            cursor.execute("SELECT SUM(preco * qnt_estoque) FROM produtos_tb")
            valor_estoque = cursor.fetchone()[0] or 0
            
            cursor.execute("SELECT COUNT(*) FROM produtos_tb WHERE qnt_estoque < qnt_minima")
            produtos_baixo_estoque = cursor.fetchone()[0]
            
            cursor.execute("SELECT COUNT(*) FROM movimentacao_tb WHERE tipo_movimentacao = 'ENTRADA'")
            total_entradas = cursor.fetchone()[0]
            
            cursor.execute("SELECT COUNT(*) FROM movimentacao_tb WHERE tipo_movimentacao = 'SAIDA'")
            total_saidas = cursor.fetchone()[0]
            
            print("ESTATÍSTICAS GERAIS:")
            print(f"Total de Funcionários: {total_funcionarios}")
            print(f"Total de Fornecedores: {total_fornecedores}")
            print(f"Total de Produtos: {total_produtos}")
            print(f"Produtos com Estoque Baixo: {produtos_baixo_estoque}")
            print(f"Total de Entradas: {total_entradas}")
            print(f"Total de Saídas: {total_saidas}")
            print(f"Valor Total em Estoque: R$ {valor_estoque:.2f}")
            
            print("\nÚLTIMOS FORNECEDORES CADASTRADOS:")
            cursor.execute('''
                SELECT nome_fantasia, categoria_produtos 
                FROM fornecedores_tb 
                ORDER BY id_fornecedor DESC 
                LIMIT 5
            ''')
            
            ultimos_forn = cursor.fetchall()
            for forn in ultimos_forn:
                print(f"  - {forn[0]} ({forn[1] or 'Sem categoria'})")
        
        except mysql.connector.Error as e:
            print(f"Erro ao gerar relatório: {e}")
        finally:
            cursor.close()
        
        self.pausar()
    
    def executar(self):
        """Método principal para executar o sistema"""
        try:
            while True:
                if self.login():
                    self.menu_principal()
                    break
                else:
                    continuar = input("\nDeseja tentar novamente? (s/n): ").lower()
                    if continuar != 's':
                        break
        except KeyboardInterrupt:
            print("\n\nSistema interrompido pelo usuário.")
        finally:
            if self.conn:
                self.conn.close()
                print("Conexão com o banco fechada.")

# Executar o sistema
if __name__ == "__main__":
    sistema = SistemaQueijaria()
    sistema.executar()