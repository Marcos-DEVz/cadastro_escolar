# 📊 Relatório de Erros - Sistema Pronatec

1. **Conexão com Banco de Dados (Inconsistência)**  
   O Problema: Você criou um arquivo config.php correto, mas nenhum dos outros arquivos (inserir.php, listar.php, buscar.php) está usando ele.

   Resultado: O sistema não consegue conversar com o banco de dados porque não sabe a "senha" ou o "caminho" em cada página individualmente.

   Como corrigir: Adicione `include 'config.php';` no topo dos seus arquivos PHP.

2. **Falta de Lógica de Processamento**  
   - inserir.php e agenda.php: Os formulários existem, mas não há código PHP para salvar as informações no banco. Ao clicar em "Cadastrar", a página apenas recarrega e nada acontece.
   
   - editar.php: Este arquivo é apenas um modelo. Ele tenta exibir dados de uma variável $aluno que ainda não foi criada/buscada no banco.
   
   - excluir.php: O link para excluir existe no listar.php, mas o arquivo que deveria realizar a exclusão não foi enviado ou criado.

3. **Divergência entre SQL e Formulários**  
   Campo Faltante: No seu formulário de inserir.php, você pede a Data de Nascimento. No entanto, na sua tabela alunos no arquivo alunos.sql, essa coluna não existe.
   
   Erro de Execução: Se você tentar salvar a data de nascimento agora, o banco de dados dará erro porque não tem onde guardar essa informação.

4. **Erros Estruturais no listar.php**  
   Este arquivo possui dois erros críticos de lógica:
   
   - Colunas extras: O cabeçalho da tabela (<thead>) define 4 colunas, mas o corpo da tabela (<tbody>) tenta mostrar 6 colunas (ID, Nome, Matrícula, Email, Telefone, Ações). Isso vai deixar o visual da tabela quebrado.
   
   - Dados Faltantes na Query: O código faz um SELECT id, nome, email, mas logo abaixo tenta exibir $row["matricula"] e $row["telefone"]. Como esses dados não foram selecionados na consulta, eles aparecerão vazios ou darão erro de "índice indefinido".

5. **Segurança (SQL Injection)**  
   buscar.php: O código de busca está inserindo a variável diretamente na consulta SQL (LIKE '%$search%'). Isso é um risco de segurança. O ideal é usar Prepared Statements (Consultas Preparadas) para proteger os dados.