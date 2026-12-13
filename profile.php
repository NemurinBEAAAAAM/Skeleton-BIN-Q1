<?php
// Von Linus Haar
// pixelart-studio/profile.php
// TODO: Profilseite mit semantischem HTML erstellen und mit CSS stylen.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelArt Studio | Profil</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <nav>
        <ul>
            <li><a href="#start">Start</a></li>
            <li><a href="#leistungen">Leistungen</a></li>
            <li><a href="#kontakt">Kontakt</a></li>
        </ul>
    </nav>

    <main>
        <section id="start">
            <p>
                PixelArt Studio ist eine kreative Agentur,
                die sich auf modernes Grafikdesign, digitale Kunst
                und individuelle PixelArt-Projekte spezialisiert hat.
            </p>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>