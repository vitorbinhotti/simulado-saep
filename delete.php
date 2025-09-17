<?php
    include 'db.php';
    $id = $_GET['id'];

    $sql_atividades = "DELETE FROM atividades WHERE id_turma=$id";
    $mysqli->query($sql_atividades);

    $sql_turma = "DELETE FROM turmas WHERE id=$id";
    if($mysqli->query($sql_turma) === true){
        echo "Registro excluído com sucesso.";
    }else{
        echo "Erro: " . $sql_turma . "<br>" . $mysqli->error;
    }
    $mysqli->close();
    header("Location: index.php");
    exit();
?>