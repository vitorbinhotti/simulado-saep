<?php

include 'db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $nome = $_POST['nome'];

    $sql = "UPDATE turmas SET id ='$id', nome ='$nome' WHERE id = $id";

    if ($mysqli->query($sql) === true) {
        echo "Registro editado com sucesso.";
    } else {
        echo "Erro" . $sql . "<br>" . $mysqli->error;
    }

    $mysqli->close();
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM turmas WHERE id=$id";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="reset.css">
    <title>Editar Turmas</title>
</head>

<body>
    <form action="edit.php?id=<?php echo $row['id']; ?>" method="POST">
        <div class="card">
            <label for="id">ID:</label>
            <input type="text" name="id" value="<?php echo $row['id']; ?>" required>
            <br><br>
            <label for="nome">Nome:</label>
            <input type="name" name="nome" value="<?php echo $row['nome']; ?>" required>
            <br><br>
            <input type="submit" value="Atualizar">
        </div>
    </form>

</body>

</html>