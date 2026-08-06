<?php
// pixelart-studio/login.php
// TODO: Session-basierte Login-Simulation für geschützten Bereich anlegen.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelArt Studio | Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="login">
            <h1>Login</h1>
            <p>TODO: Login-Formular implementieren und Sessions verwenden.</p>

            <form action="login.php" method="post">
                <label for="username">Benutzername</label>
                <input type="text" id="username" name="username" placeholder="Benutzername">

                <label for="password">Passwort</label>
                <input type="password" id="password" name="password" placeholder="Passwort">

                <button type="submit">Anmelden</button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
