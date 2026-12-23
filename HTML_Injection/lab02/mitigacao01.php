<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SITE VULNERAVEL</title>

	<style>
		*{
			margin: 0px;
			padding: 0px;

			font-family: Verdana, sans-serif;
			box-sizing: border-box;
		}

		html, body{
			height: 100vh;
			width:  100vw;
		}

		body{
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.divPrincipal{
			display: grid;
			grid-template-rows: auto 2fr;

			height: 50%;
			width:  30%;

			border: 2px solid #ccc;
			border-radius: 10px;
		}

		.divPrincipal h2{
			justify-self: center;
			align-self: center;

			padding: 10px;
		}

		.formulario{
			display: flex;
			flex-flow: column nowrap;

			justify-content: center;
			align-items: center;
			gap: 20px;
		}

		.formulario input{
			height: 12%;
			width:  70%;

			border: 1px solid darkgray;
			border-radius: 5px;
			outline: none;

			text-indent: 10px;
			transition: border-color .2s ease;
		}

		.formulario input:focus{
			border-color: lightblue;
		}

		.formulario button{
			margin: 10px 0px;
			
			height: 15%;
			width: 40%;

			border: 1px solid darkgray;
			border-radius: 5px;
			cursor: pointer;
		}

		#_logado{
			display: none;
		}
	</style>
</head>
<body>
	<div class="divPrincipal" id="_deslogado">
		<h2>LOGIN</h2>
		<form  action="" class="formulario" autocomplete="off">
			<input type="text" name="user" id="_user" placeholder="Usuario">
			<input type="password" name="pass" id="_pass" placeholder="Senha">
			<button type="submit" id="_btnAcessar">Acessar</button>
		</form>
	</div>
	<div class="divPrincipal" id="_logado">
		<h2>Seja bem vindo!</h2>
		<div class="formulario">
			<p>Voce esta logado como usuario:</p>
			<p><?=htmlspecialchars($_GET["user"] ?? "")?></p>
			<button type="button" id="_btnSair">Sair</button>
		</div>
	</div>
	<script>
		const deslogado = document.querySelector("#_deslogado");
		const logado    = document.querySelector("#_logado");
		var aux = localStorage.getItem("logado");

		if (aux === "true") {
			deslogado.style.display = "none";
			logado.style.display = "grid";

		} else {
			logado.style.display = "none";
			deslogado.style.display = "grid";
		}

		document.querySelector("#_btnAcessar").addEventListener("click", () => {
			deslogado.style.display = "none";
			logado.style.display = "grid";
			localStorage.setItem("logado", "true");
		})


		document.querySelector("#_btnSair").addEventListener("click", () => {
			logado.style.display = "none";
			deslogado.style.display = "grid";
			localStorage.removeItem("logado");
		})
	</script>
</body>
</html>