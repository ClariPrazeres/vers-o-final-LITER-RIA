<?php

    if(!empty($_GET['id']))
    {
        require('connector.php');

        $id = $_GET['id'];

        $sqlSelect = "SELECT * FROM tblcadastro WHERE id=$id";

        $result = $pdo->query($sqlSelect);

        if($result->rowCount() > 0)
        {
           $sqlDelete = "DELETE FROM tblcadastro WHERE id=$id";
           $resultDelete = $pdo->query($sqlDelete);

        }
        header('Location: sistema.php');

    }

?>