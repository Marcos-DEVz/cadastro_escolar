<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Curso Pronatec - Buscar Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light" style="min-height: 100vh;">
    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <div class="w-100" style="max-width: 600px;">
            <h1 class="text-center mb-4">Buscar Aluno</h1>
            <p class="text-center mb-4">Utilize o formulário abaixo para localizar o cadastro de um aluno.</p>
            <form action="buscar.php" method="POST">
                <div class="mb-3">
                    <label for="search" class="form-label">Nome do Aluno</label>
                    <input type="text" class="form-control" id="search" name="search" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Buscar</button>
            </form>
            <div class="mt-4">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $search = htmlspecialchars($_POST['search']);
                    // Aqui você deve adicionar a lógica para buscar o aluno no banco de dados
                    // e exibir os resultados. Este é um exemplo de como você pode fazer isso.
                    
                    // Exemplo de conexão com o banco de dados (substitua com suas credenciais)
                    /*
                    $conn = new mysqli("localhost", "username", "password", "database");
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    
                    $sql = "SELECT * FROM alunos WHERE nome LIKE '%$search%'";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        echo "<ul class='list-group'>";
                        while($row = $result->fetch_assoc()) {
                            echo "<li class='list-group-item'>" . $row['nome'] . " - " . $row['email'] . "</li>";
                        }
                        echo "</ul>";
                    } else {
                        echo "<div class='alert alert-warning'>Nenhum aluno encontrado.</div>";
                    }
                    $conn->close();
                    */
                }
                ?>
            </div>
        </div>
    </div>
    <footer>
        <div class="text-center mt-4 mb-3">
            <p>&copy; 2025 Curso Pronatec - Todos os direitos reservados.</p>
            <p>Desenvolvido por João Mesquita</p>
        </div>
    </footer>
</body>
</html>