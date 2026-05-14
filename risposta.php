<html>
	<head>
		<title> Risposta </title>
		<style>
			p {
				background-color: #FFAA22;
			}
		</style>
	</head>
	<body>
		<h1> risposta </h1>
		<p> FORM POST </p>
		
		<?php
			$tipo_da_Get = $_GET["tipo"];
			$colore_da_Get = $_GET["colore"];
			$tipo_da_Post = $_POST["tipo"];
			$colore_da_Post = $_POST["colore"];
		?>
		
		<p>GET parameters:</p><br>
			TIPO: <?php echo $tipo_da_Get;?><br>
			COLORE: <?php echo $colore_da_Get;?><br>
			<br>
		<p>POST parameters:</p><br>
			TIPO: <?php echo $tipo_da_Post;?><br>
			COLORE: <?php echo $colore_da_Post;?><br>
		
	</body>
</html>