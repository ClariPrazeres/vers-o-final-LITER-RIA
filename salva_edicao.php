<?php

    require('connector.php');

    if(isset($_POST['update']))
    {
        $id = $_POST['id'];
        $email = $_POST["email"];
        $nome = $_POST["nome"];
        $estado = $_POST["estado"];
        $data_nasc = $_POST["data_nasc"];
        $senha = $_POST["senha"];

        $sqlUpdate = "UPDATE tblcadastro SET email='$email',nome='$nome',estado='$escuro',data_nasc='$data_nasc',senha='$senha' WHERE id='$id'";

        $result = $pdo->query($sqlUpdate);
    }

    header('Location: sistema.php');
    exit();
?>