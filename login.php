<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>

        <?php
        include 'db.php';

        $msg = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nome = $_POST["nome"] ?? "";
            $senha = $_POST["senha"] ?? "";

            $stmt = $mysqli->prepare("SELECT id, nome, senha FROM professores WHERE nome=? AND senha=?");
            $stmt->bind_param("ss", $nome, $senha);
            $stmt->execute();
            $result = $stmt->get_result();
            $dados = $result->fetch_assoc();
            $stmt->close();

            if ($dados) {
                $_SESSION["user_id"] = $dados["id"];
                $_SESSION["nome"] = $dados["nome"];
                $_SESSION["senha"] = $dados["senha"];
                header("Location: index.php");
                exit;
            } else {
                $msg = "Usuário ou senha incorretos!";
            }
        }
        ?>
<body>
    <form method="POST">
        <input type="text" name="nome" placeholder="Username" required>
        <input type="password" name="senha" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
    </form>
</body>

</html>