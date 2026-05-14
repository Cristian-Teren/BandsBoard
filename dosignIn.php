<?php
	require 'connect.php';
	$username = $_POST['username'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
	$email = $_POST['email'];
	
	try{
		$pdo = connectDB();
		echo "connessione riuscita";
		$sql = "INSERT INTO credentials (username, password, email) VALUES (:username, :password, :email)";
		
		$stmt = $pdo->prepare($sql);
		
		$stmt->bindParam(':username', $username);
		$stmt->bindParam(':password', $password);
		$stmt->bindParam(':email', $email);
		
		$stmt->execute();
	} catch(PDOException $e){
		$error_message = "Errore durante il recupero dei dati: " . $e->getMessage();
	}
	
	header("Location: login.php");
?>