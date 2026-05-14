<?php
session_start();

$logged = $_SESSION['loggedin'] ?? false;
$username = $_SESSION['username'] ?? "";

if (!$logged || $username == "") {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'theme-default';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login Choice - BandBoard</title>

    <!-- CSS principale -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

    <style>
        /* Pulsanti in colonna con gap ridotto tra Band e User */
        .links {
            display: flex;
            flex-direction: column;
            gap: 8px;  /* ridotto da 15px */
            margin-top: 30px;
            align-items: center;
        }

        .links .btn {
            width: 220px;
            text-align: center;
        }

        /* Pulsante Home in alto a sinistra */
        #home-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-size: 20px;
            text-decoration: none;
            z-index: 1000;
            transition: 0.3s;
        }
        #home-btn:hover { background: #8b1e3f; }

        /* Logout in basso a sinistra */
        #logout-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-size: 20px;
            text-decoration: none;
            cursor: pointer;
            z-index: 1000;
            transition: 0.3s;
        }

        #logout-btn:hover { background: #8b1e3f; }
    </style>
</head>

<body class="<?php echo $theme; ?>">

    <!-- dettagli sfondo -->
    <div class="line first"></div>
    <div class="line second"></div>

    <!-- card centrale -->
    <div class="card">
        <div class="side-text">WELCOME BACK</div>

        <div class="title">
            Band<span>Board</span>
        </div>

        <div class="desc">
            Benvenuto, <strong><?php echo htmlspecialchars($username); ?></strong>!<br>
            Scegli come accedere:
        </div>

        <div class="links">
            <a href="BandPage.php" class="btn">Accedi come Band</a>
            <a href="UserPage.php" class="btn">Accedi come User</a>
        </div>
    </div>

    <!-- Pulsante Home in alto a sinistra -->
    <a href="index.php" id="home-btn" title="Home">🏠</a>

    <!-- Logout in basso a sinistra -->
    <a href="logout.php" id="logout-btn" title="Logout">⎋</a>

    <!-- Rotellina tema -->
    <div id="theme-picker">⚙️
        <div id="theme-options">
            <button data-theme="theme-default">Base</button>
            <button data-theme="theme-red-black">Rosso/Nero</button>
            <button data-theme="theme-purple-red">Viola/Rosso</button>
            <button data-theme="theme-white-black">Bianco/Nero</button>
            <button data-theme="theme-wood-white">Legno/Bianco</button>
        </div>
    </div>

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

        const savedTheme = "<?php echo $theme; ?>";
        applyTheme(savedTheme);
    </script>

</body>
</html>