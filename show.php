<?php
// solo per debug
ini_set('display_errors', 'On');
error_reporting(E_ALL);

require 'connect.php';
$bands = [];
try {
    $pdo = connectDB();

    // Query SQL
    $sql = "SELECT nome, genre, year FROM band ORDER BY id ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $bands = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // eventuale errore
    $error_message = "Errore durante il recupero dei dati: " . $e->getMessage();
}
$pdo = null;
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Elenco Band</title>
<style>
body { font-family: sans-serif; margin: 20px; }
h2 { color: #333; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
th { background-color: #f2f2f2; }
.vuoto { color: gray; font-style: italic; }
.error { color: red; font-weight: bold; }
</style>
</head>
<body>

<h2>Elenco di tutte le band</h2>
<hr>

<?php

if (isset($error_message)) {
    print("<p class='error'>$error_message</p>");

    print "</body></html>";
    exit;
}

if (empty($bands)) {
    print("<p> Nessuna band trovata nella tabella `band`.</p>");
} else {
    print("
    <table>
    <thead>
    <tr>
    <th>ID</th>
    <th>Matricola</th>
    <th>Titolo Libro</th>
    <th>Data Inizio</th>
    <th>Data Restituzione</th>
    <th>Note</th>
    </tr>
    </thead>
    <tbody>
    ");

    foreach ($bands as $band) {

        $id = htmlspecialchars($band['id']);
        $name = htmlspecialchars($band['name']);
        $genre = htmlspecialchars($band['genre']);
        $year = htmlspecialchars($band['year']);

        print ("
        <tr>
        <td>$id</td>
        <td>$name</td>
        <td>$genre</td>
        <td>$year</td>
        </tr>
        ");
    }
    print("</tbody>
    </table>
    ");

}

?>
</body>
</html>
