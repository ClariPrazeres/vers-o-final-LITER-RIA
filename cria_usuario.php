<?php

    require("connector.php");

    if(isset($_POST)){

        $email = $_POST["email"];
        $nome = $_POST["nome"];
        $estado = $_POST["estado"];
        $data_nasc = $_POST["data_nasc"];
        $senha = $_POST["senha"];
        
        $check_query = "SELECT COUNT(*) FROM tblcadastro WHERE email = ?";
        $check_stmt = $pdo->prepare($check_query);
        $check_stmt->execute([$email]);
        $email_existe = $check_stmt->fetchColumn();

        if ($email_existe > 0) {
            echo "<script>
                    alert('Atenção: Este e-mail já está cadastrado! Utilize outro e-mail ou faça login.');
                    window.location.href = 'index.php'; 
                  </script>";
            exit();
        } else {
            $insert_query = "INSERT INTO tblcadastro (email, nome, estado, data_nasc, senha) VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($insert_query);
            
            $stmt->execute([$email, $nome, $estado, $data_nasc, $senha]); 

            header("Location: login.php");
            exit();
        }
    }
