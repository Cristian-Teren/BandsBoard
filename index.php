<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>BandBoard</title>

    <!-- CSS esterno -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
</head>

<body>

    <!-- dettagli sfondo -->
    <div class="line first"></div>
    <div class="line second"></div>

    <!-- contenuto -->
    <div class="card">
        <div class="side-text">MUSIC PLATFORM</div>

        <div class="title">
            Band
            <span>Board</span>
        </div>

        <div class="desc">
            A curated space for bands and solo artists.<br>
            Profiles, genres, years and identity.
        </div>

        <a href="login.php" class="btn">ENTER</a>
    </div>

    <?php
		#Implementazione della funzione per i cookies
	
        // Recupera dati dei cookie se esistono
        $lastVisit = $_COOKIE['lastVisit'] ?? "Prima visita";
        $lastIP = $_COOKIE['lastIP'] ?? "Nessun IP salvato";

        // Salva/aggiorna cookie data e IP
        setcookie("lastVisit", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");
        setcookie("lastIP", $_SERVER['REMOTE_ADDR'], time() + (86400 * 30), "/");

        // Mostra informazioni all'utente
        echo "<div style='position:fixed; bottom:100px; right:20px; color:white; font-size:14px;'>";
        echo "Ultima visita: " . $lastVisit . "<br>";
        echo "Ultimo IP: " . $lastIP;
        echo "</div>";
    ?>

    <!-- Rotellina tema -->
    <div id="theme-picker">
        ⚙️
        <div id="theme-options">
            <button data-theme="theme-default">Base</button>
            <button data-theme="theme-red-black">Rosso/Nero</button>
            <button data-theme="theme-purple-red">Viola/Rosso</button>
            <button data-theme="theme-white-black">Bianco/Nero</button>
            <button data-theme="theme-wood-white">Legno/Bianco</button>
        </div>
    </div>

    <!-- JS tema -->
    <script>
        const picker = document.getElementById("theme-picker");
        const options = document.getElementById("theme-options");

        picker.addEventListener("click", () => {
            options.style.display = options.style.display === "block" ? "none" : "block";
        });

        function setCookie(name, value, days) {
            const d = new Date();
            d.setTime(d.getTime() + (days*24*60*60*1000));
            document.cookie = name + "=" + value + ";path=/;expires=" + d.toUTCString();
        }

        function getCookie(name) {
            const value = "; " + document.cookie;
            const parts = value.split("; " + name + "=");
            if (parts.length === 2) return parts.pop().split(";").shift();
        }

        function applyTheme(theme) {
            document.body.className = theme;
        }

        document.querySelectorAll("#theme-options button").forEach(btn => {
            btn.addEventListener("click", () => {
                const theme = btn.dataset.theme;
                applyTheme(theme);
                setCookie("theme", theme, 30);
            });
        });

        const savedTheme = getCookie("theme") || "theme-default";
        applyTheme(savedTheme);
    </script>

</body>
</html>
