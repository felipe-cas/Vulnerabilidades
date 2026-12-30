<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CSS Injection</title>
	<style>
		*{
			padding: 0px;
			margin:  0px;
		}

		html, body{
			height: 100vh;
			width:  100vw;
		}

		body{
			display: flex;
			flex-flow: column nowrap;

			justify-content: center;
			align-items: center;

			background-color: <?=$_GET['cores'] ?? "#FFF"?>;
		}

		main{
			display: flex;
			flex-flow: column nowrap;

			justify-content: center;
			align-items: center;
			gap: 20px;

			height: 250px;
			width: 500px;

			background-color: #EEE;

			border-radius: 15px;
			box-shadow: 0px 0px 15px rgba(200, 200, 200, 0.6);
		}

		.class_input{
			height: 25px;
			width: 120px;
		}
	</style>
</head>
<body>
	<main>
		<h1>Mude a cor desta página!</h1>
		<form action="" method="GET">
			<label for="_cores">Cor:</label>
			<select id="_cores" name="cores" class="class_input" required>
				<option value="" disabled selected>Selecione...</option>
				<option value="red">Vermelho</option>
				<option value="blue">Azul</option>
				<option value="yellow">Amarelo</option>
				<option value="green">Verde</option>
			</select>
			<button type="submit" class="class_input">Mudar</button>
		</form>
	</main>
</body>
</html>