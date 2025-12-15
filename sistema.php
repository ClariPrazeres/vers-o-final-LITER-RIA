<?php

session_start();
require('connector.php');
//print_r($_SESSION);
if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) 
{       
        unset($_SESSION['email']);     
        unset($_SESSION['senha']);
        header('Location: login.php');
        exit();
    } 
        $logado = $_SESSION['email'];

        $sql = "SELECT * FROM tblcadastro ORDER BY id DESC";

        $result = $pdo->query($sql);

        //print_r($result);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema | Literária DB</title>
</head>
<style>
     body {
            background:
                linear-gradient(rgba(105, 44, 0, 0.5),rgba(105, 44, 0, 0.5)),
                url(https://images.unsplash.com/photo-1554290410-4be2dfbe66f8?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D) no-repeat;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: whitesmoke;
        }

        .navbar {
            background-color: #e8d1a7;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            list-style-type: none;
            margin: 0;       
            width: 100%;
            color: #743014;
        }

        .botao-sair-container {
            margin-left: auto;
            margin-right: 45px;
        }

        .botao-estilo {
            background-color: #743014;
            color: whitesmoke;
            padding: 8px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        h1 {
            text-align: center;
            margin-top: 50px;
            margin-left: 0;
            margin-right: 0;
        }

        .tabela-container {
            text-align: center;
            margin-top: 50px;
        }

        .tabela-dados {
            margin: 30px auto;
            width: 80%;
            border-collapse: collapse;
            background-color: rgba(232, 209, 167, 0.1);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); 
            overflow: hidden;
        }

        .tabela-dados thead {
            background-color: #e8d1a7;
            color: #743014; 
            font-weight: bold;
            border-bottom: 3px solid #743014;
        }

        .tabela-dados th {
            padding: 12px 15px;
            text-align: left;
            white-space: nowrap; 
        }

        .tabela-dados td {
            padding: 10px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15); /* Borda branca bem sutil */
            text-align: left;
            vertical-align: top;
        }

        .tabela-dados tbody tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .tabela-dados tbody tr:hover {
            background-color: rgba(116, 48, 20, 0.3); /* Um marrom escuro sutil ao passar o mouse */
        }

        .btn-action {
            color: #ffffffff; 
            text-decoration: none; 
            transition: color 0.2s ease-in-out; 
        }

        .btn-action svg {
            fill: currentColor; 
        }

        .btn-action:hover {
            color: #743014; 
        }
    
</style>
<body>
    <nav class="navbar">
        <p>Sistema | Literária DB</p>
        <div class="botao-sair-container">
            <a href="sair.php" class="botao-estilo">Sair</a>
        </div>
    </nav>
    <?php
         echo "<h1>Bem-vindo(a) <u>$logado</u> ao Sistema Literária DataBase</h1>";
    ?>
    <div class="tabela-container">
        <table class="tabela-dados">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Nome</th>
                    <th>Estado</th>
                    <th>Data_nasc</th>
                    <th>Senha</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    while($user_data = $result->fetch(PDO::FETCH_ASSOC)) 
                    {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($user_data["id"]) . "</td>";
                        echo "<td>" . htmlspecialchars($user_data["email"]) . "</td>";
                        echo "<td>" . htmlspecialchars($user_data["nome"]) . "</td>";
                        echo "<td>" . htmlspecialchars($user_data["estado"]) . "</td>";
                        echo "<td>" . htmlspecialchars($user_data["data_nasc"]) . "</td>";
                        echo "<td>" . htmlspecialchars($user_data["senha"]) . "</td>"; 
                        echo "<td>
                            <a href='editar.php?id=" . htmlspecialchars($user_data['id']) . "' class='btn-action'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
                                    <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
                                    <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z'/>
                                </svg>
                            </a>

                            <a href='excluir.php?id=" . htmlspecialchars($user_data['id']) . "' class='btn-action'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
                                    <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5'/>
                                </svg>
                            </a>
                        </td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>