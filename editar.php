<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Curso Pronatec - Editar Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4">Editar Dados do Aluno</h1>
        <?php
        // Aqui você deve incluir a lógica para buscar os dados do aluno a ser editado
        // e preencher o formulário com esses dados.
        // Exemplo:
        // $aluno = buscarAlunoPorId($_GET['id']);
        ?>
        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $aluno['nome']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $aluno['email']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" class="form-control" id="telefone" name="telefone" value="<?php echo $aluno['telefone']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <footer>
        <div class="text-center mt-4 mb-3">
            <p>&copy; 2025 Curso Pronatec - Todos os direitos reservados.</p>
            <p>Desenvolvido por João Mesquita</p>
        </div>
    </footer>
</body>
</html>