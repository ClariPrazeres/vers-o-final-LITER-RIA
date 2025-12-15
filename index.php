<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Literária</title>

    <style>
        body {
            background:
                linear-gradient(rgba(105, 44, 0, 0.5),rgba(105, 44, 0, 0.5)),
                url(https://images.unsplash.com/photo-1554290410-4be2dfbe66f8?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D) no-repeat;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #743014;
            padding: 60px 50px;
            border-radius: 17px;
            color: whitesmoke;
            box-shadow: 4px 8px 20px rgba(0, 0, 0, 0.5);
            width: 600px;
            max-width: 90%;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #e8d1a7;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: span 2;
        }

        label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #e8d1a7;
        }

        input,
        select {
            padding: 12px 15px;
            background-color: whitesmoke;
            border: 2px solid transparent;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
        }

        input:focus,
        select:focus {
            border-color: #e8d1a7;
            background-color: white;
            box-shadow: 0 0 0 2px rgba(232, 209, 167, 0.2);
        }

        .button {
            background-color: #e8d1a7;
            border: none;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            color: #743014;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            grid-column: span 2;
        }

        .button:hover {
            background-color: #d4b98c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .button:active {
            transform: translateY(0);
        }

        .cadastro {
            color: #e8d1a7;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
        }

        .cadastro:hover {
            color: white;
            text-decoration: underline;
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #743014;
            cursor: pointer;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .container {
                padding: 40px 30px;
                width: 95%;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .full-width {
                grid-column: span 1;
            }

            .button {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Cadastro</h1>

        <form action="cria_usuario.php" method="POST" onsubmit="return verificarSenhas()">
            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Endereço de e-mail:</label>
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="Digite seu e-mail"
                    >
                </div>

                <div class="form-group">
                    <label for="nome">Nome de usuário</label>
                    <input
                        type="text"
                        name="nome"
                        required
                        placeholder="Digite o seu nome de usuário"
                    >
                </div>

                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select name="estado" required>
                        <option value="" disabled selected>Selecione seu estado</option>
                        <option value="pernambuco">Pernambuco</option>
                        <option value="paraiba">Paraíba</option>
                        <option value="rio_grande_norte">Rio Grande do Norte</option>
                        <option value="sergipe">Sergipe</option>
                        <option value="maranhao">Maranhão</option>
                        <option value="bahia">Bahia</option>
                        <option value="piaui">Piauí</option>
                        <option value="ceara">Ceará</option>
                        <option value="alagoas">Alagoas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="data_nasc">Data de Nascimento:</label>
                    <input type="date" name="data_nasc" required>
                </div>

                <div class="form-group">
                    <label for="senha">Digite sua senha:</label>
                    <div class="password-container">
                        <input type="password" name="senha" id="senha">
                        <button
                            type="button"
                            class="toggle-password"
                            onclick="toggleSenha('senha', this)"
                        >
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmar_senha">Confirme sua senha:</label>
                    <div class="password-container">
                        <input type="password" name="confirmar_senha" id="confirmar_senha">
                        <button
                            type="button"
                            class="toggle-password"
                            onclick="toggleSenha('confirmar_senha', this)"
                        >
                        </button>
                    </div>
                </div>

                <input type="submit" name="enviar" class="button">
            </div>
            <a href="login.php" class="cadastro">Já tem uma conta? Faça login</a>
        </form>
    </div>

    <script>
        function verificarSenhas() {
            let senha = document.getElementById("senha").value;
            let confirmarSenha = document.getElementById("confirmar_senha").value;

            if (senha !== confirmarSenha) {
                alert("Erro: as senhas não são iguais!");
                return false;
            }

            return true;
        }

        function toggleSenha(idCampo, botao) {
            let input = document.getElementById(idCampo);

            if (input.type === "password") {
                input.type = "text";
                botao.innerText = "";
            } else {
                input.type = "password";
                botao.innerText = "";
            }
        }
    </script>
</body>
</html>
