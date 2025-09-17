<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $id_professor = $_POST['id_professor'];

    $sql = "INSERT INTO turmas (id,nome, id_professor) VALUES ('$id','$nome', '$id_professor')";

    if ($mysqli->query($sql) === true) {
        echo "Novo registro criado com sucesso.";
    } else {
        echo "Erro" . $sql . "<br>" . $conn->error;
    }
    header("Location: index.php");
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="reset.css">
    <title>Adicionar Turma</title>
</head>

<body>
    <form method="POST">
        <div class="card">
            <label for="id">ID:</label>
            <input type="text" name="id" required>
            <br><br>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" required>
            <br><br>
            <label for="id_professor">ID Professor:</label>
            <input type="text" name="id_professor" required>
            <br><br>
            <button type="submit">Adicionar</button>
        </div>
    </form>
</body>

</html>