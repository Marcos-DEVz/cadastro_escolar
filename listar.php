<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Curso Pronatec - Listar Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4">Lista de Alunos Cadastrados</h1>
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Conexão com o banco de dados
                        $conn = new mysqli('localhost', 'usuario', 'senha', 'banco_de_dados');

                        // Verifica se a conexão foi bem-sucedida
                        if ($conn->connect_error) {
                            die("Erro de conexão: " . $conn->connect_error);
                        }

                        // Consulta para obter todos os alunos
                        $sql = "SELECT id, nome, email FROM alunos";
                        $result = $conn->query($sql);

                        // Verifica se existem resultados
                        if ($result->num_rows > 0) {
                            // Saída dos dados de cada linha
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>".htmlspecialchars($row["id"])."</td>
                                        <td>".htmlspecialchars($row["nome"])."</td>
                                        <td>".htmlspecialchars($row["matricula"])."</td>
                                        <td>".htmlspecialchars($row["email"])."</td>
                                        <td>".htmlspecialchars($row["telefone"])."</td>
                                        <td>
                                            <a href='editar.php?id={$row['id']}' class='btn btn-warning btn-sm'>Editar</a>
                                            <a href='excluir.php?id={$row['id']}' class='btn btn-danger btn-sm'>Excluir</a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>Nenhum aluno cadastrado.</td></tr>";
                        }

                        // Fecha a conexão
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary">Voltar ao Menu Principal</a>
        </div>
    </div>
</body>
</html>