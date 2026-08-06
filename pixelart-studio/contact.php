<?php
// pixelart-studio/contact.php
// TODO: Formulardaten verarbeiten und in data/messages.txt speichern.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelArt Studio | Kontakt</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="contact">
            <h1>Kontakt</h1>
            <p>TODO: Formulardaten per PHP empfangen, validieren und speichern.</p>

            <form action="contact.php" method="post">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Dein Name">

                <label for="email">E-Mail</label>
                <input type="email" id="email" name="email" placeholder="name@example.com">

                <label for="message">Nachricht</label>
                <textarea id="message" name="message" rows="6" placeholder="Deine Nachricht"></textarea>

                <button type="submit">Absenden</button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
