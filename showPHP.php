<?php
	require 'connect.php';
	
	$pdo = connectDB();
	
	$sql = "SELECT sito, utente FROM credenziali";
	
	try{
		$stmt = $pdo->query($sql);
		
		$risultati = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
	} catch(\PDOException $e){}
	
	$pdo = null;
?>
<html>
	<head>
		<title>showDB</title>
	</head>
	<body>
		<?php
			foreach($risultati as $riga){
				$temp = $riga['utente'];
				echo '<p>$temp</p>';
				$temp = $riga['sito'];
				echo '<p>$temp</p>';
			}
		?>
	</body>
</html>