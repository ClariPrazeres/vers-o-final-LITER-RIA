<?php

session_start();

if (isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])) {
    // Acessa
    include_once('connector.php');
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare(
        "SELECT * FROM tblcadastro WHERE email = :email AND senha = :senha"
    );

    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

     if ($usuario) {
        // Usuário encontrado
        header('Location: literaria.php');
        exit;
    } else {
        // Usuário não encontrado → ALERT
        echo "<script>
            alert('Usuário não cadastrado');
            window.location.href = 'login.php';
        </script>";
        exit;
    }
} else {
    // Não acessa
    header('Location: login.php');
    exit;
}
?>