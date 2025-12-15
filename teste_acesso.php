<?php

session_start();

if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha']))
{
    require('connector.php');
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    //print_r("Email:" . $email);
    //print_r("Senha:" . $senha);

    $stmt = $pdo->prepare(
        "SELECT * FROM tblcadastro WHERE email = :email AND senha = :senha"
    );

    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();

    $num_rows = $stmt->rowCount();

    if($num_rows > 0)
    {
        $_SESSION['email'] = $email;       
        $_SESSION['senha'] = $senha; 
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        header('Location: sistema.php');
        exit();
    } else {
        
        unset($_SESSION['email']);     
        unset($_SESSION['senha']);
        header('Location: login.php');
    }  
}
else
{
    header('Location: acesso.php');
    exit();
}
?>