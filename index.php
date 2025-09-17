<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="reset.css">
    <title>Bem-Vindo</title>
</head>

<body>
    <nav class="nav">
        <?php if (!empty($_SESSION["user_id"])): ?>
            <div class="card">
                <h3>Bem-vindo, <?= $_SESSION["nome"] ?>!</h3>
            </div>
            
            <p><a href="logout.php?logout=1">Sair</a></p>

        <?php else: ?>
            <h3>Login</h3>
            <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
            <form method="post">
                <input type="text" name="username" placeholder="Usuário" required>
                <input type="password" name="password" placeholder="Senha" required>
                <button type="submit">Entrar</button>
            </form>
        <?php endif; ?>
    </nav>

        <div class="titulo-pagina">
            <p>Turmas</p>
        </div>

        <div class="adicionar-turma">
            <a href="adicionar.php">Cadastrar Turmas</a>
        </div>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nome da Turma</th>
                <th>Ações</th>
            </tr>
            <?php
            $result = $mysqli->query("SELECT id, nome FROM turmas");
            while ($turma = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($turma['id']) ?></td>
                    <td><?= htmlspecialchars($turma['nome']) ?></td>
                    <td>
                        <a href="delete.php?id=<?= htmlspecialchars($turma['id']) ?>" class="excluir">Excluir</a>
                        |
                        <a href="edit.php?id=<?= htmlspecialchars($turma['id']) ?>" class="editar">Editar</a>
                        |
                        <a href="visualizar.php" class="visualizar">Visualizar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
</body>

</html>