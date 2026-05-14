<<html>
<head><title PAGINA LEGGE DATABASE></title></head>
<body>
Questa pagina legge da DATABASE<br>
<?php
  // prepara i parametri di connessione
  $servername = "172.16.1.99";
  $username = "ut20486";  
  $password = "pw20486";
  // Create connection to DATABASE
  $conn = new mysqli($servername, $username, $password);
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  echo "Connected successfully <br>";
   
  $q = "SELECT name, genre, year FROM db20486.band";
  // chiedi al DB l’interrogazione contenuta in $q
  // composta in precedenza utilizzando i parametri
  $result = $conn->query($q); // Ad esempio "SELECT id, nome, cognome FROM Studenti";
   
  // leggi i risultati della interr_query
  if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
      // stampa i risultati
      echo "prodotto: ".$row["nome"]." - ".$row["descrizione"]." ". $row["prezzo"]."<br>";
    }
  } else {
    echo "0 results";
  }

  $conn->close(); // chiudo la connessione
?>

</body>
</html>