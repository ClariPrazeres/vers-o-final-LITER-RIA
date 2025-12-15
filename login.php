<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Literaría</title>
    <style>
        body {
            background:
                linear-gradient(rgba(105, 44, 0, 0.5),rgba(105, 44, 0, 0.5)),
                url(https://images.unsplash.com/photo-1554290410-4be2dfbe66f8?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D) no-repeat;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        div {
            background-color: #743014;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 80px;
            border-radius: 17px;
            color:whitesmoke;
        }
        input {
            padding: 15px;
            background-color: whitesmoke;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            width: 89%;
        }
        .button {
            background-color: #e8d1a7;
            border: none;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            color: rgb(12, 4, 3);
            font-size: 15px;
        }

        .cadastro {
            color: white;
            text-decoration: none;
        }

        .cadastro:hover {
            color: #e8d1a7;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div>
        <h1>Login</h1>
        <form action="teste_login.php" method="POST">
            <label for="email">Email:</label> <br>
            <input type="email" name="email" required placeholder="Email">
            <br><br>
            <label for="senha">Senha:</label> <br>
            <input type="password" name="senha" required placeholder="Senha">
            <br><br>
            <input class="button" type="submit" name="submit" value="enviar">
            <h5>Não tem uma conta? Clique aqui e <a href="index.php" class="cadastro">cadastre-se</a></h5>
            <h5>Para administradores,<a href="acesso.php" class="cadastro"> clique aqui</a></h5>
        </form>
    </div>

    <script>
        function validateForm() {
            let x = document.forms["myForm"]["fname"].value;
            if (x == "") {
                alert("Name must be filled out");
                return false;
            }
        }
    </script>
<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>