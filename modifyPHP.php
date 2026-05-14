<?php
	require 'connect.php';
	
	$id = $_POST['id'];
	$user = $_POST['user'];
	$pass = $_POST['pass'];
	
	$pdo = connectDB();
	
	$sql = "UPDATE credenziali SET utente=user, password=pass WHERE id=id";
	
	try{
		$stmt = $pdo->prepare($sql);
		
		$stmt->bindParam(user, $user);
		$stmt->bindParam(pass, $pass);
		$stmt->bindParam(id, $id);
		
		$stmt = $pdo->execute($sql);
	} catch(\PDOException $e){}
	
	$pdo = null;
	
?>
<html>
	<head>
		<title>modifyPHP</title>
	</head>
	<body>
		<p>Credenziali aggiornate</p>
	</body>
</html>