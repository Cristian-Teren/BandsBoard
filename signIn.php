<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'theme-default';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Sign In - BandBoard</title>

    <!-- CSS principale -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

    <style>
        /* Card e form */
        .card {
            max-width: 480px;
            margin: 0 auto;
            padding: 40px;
            text-align: center;
        }

        .card .title {
            font-family: 'Oswald', sans-serif;
            font-size: 48px;
            margin-bottom: 20px;
        }

        .card .desc {
            margin-bottom: 30px;
            color: #333;
            line-height: 1.5;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input[type=text], input[type=password], input[type=email] {
            padding: 10px;
            width: 90%;
            margin: 0 auto;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            padding: 12px 30px;
            border: 1px solid #8b1e3f;
            color: #fff;
            background: #8b1e3f;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #a52b50;
        }

        /* Home in alto a sinistra */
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

        /* Rotellina tema in basso a destra */
        #theme-picker {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            z-index: 1000;
        }

        #theme-options {
            display: none;
            position: absolute;
            bottom: 50px;
            right: 0;
            background: rgba(0,0,0,0.7);
            padding: 10px;
            border-radius: 5px;
        }

        #theme-options button {
            display: block;
            margin: 5px 0;
            padding: 5px 10px;
            background: none;
            border: 1px solid #fff;
            color: #fff;
            cursor: pointer;
        }

        #theme-options button:hover {
            background: rgba(255,255,255,0.2);
        }

    </style>
</head>

<body class="<?= htmlspecialchars($theme) ?>">

    <!-- dettagli sfondo -->
    <div class="line first"></div>
    <div class="line second"></div>

    <!-- card centrale -->
    <div class="card">
        <div class="side-text">NEW USER</div>

        <div class="title">Sign<span>In</span></div>

        <div class="desc">
            Inserisci le tue credenziali per registrarti sulla piattaforma.
        </div>

        <form action="dosignIn.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit" class="btn">Registrati</button>
        </form>
    </div>

    <!-- Pulsante Home -->
    <a href="index.php" id="home-btn" title="Home">🏠</a>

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

        const savedTheme = "<?= $theme ?>";
        applyTheme(savedTheme);
    </script>

</body>
</html>