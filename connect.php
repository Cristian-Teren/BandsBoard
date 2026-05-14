<?php
function connectDB() {
	$host = '192.168.178.94';
	$db = 'bandsboard';
	$user = 'root';
	$pass = '';
	$charset = 'utf8mb4';
	$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
	$options = [
		PDO::ATTR_ERRMODE				=> PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE	=> PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES		=> false,
	];
	try {
		$pdo = new PDO($dsn, $user, $pass, $options);
		return $pdo;
	} catch (\PDOException $e) {
		die("Errore di connesisone al database: " . $e->getMessage());
	}
}
?>