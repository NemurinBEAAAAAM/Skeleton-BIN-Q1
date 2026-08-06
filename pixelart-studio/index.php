<?php
// pixelart-studio/index.php
// TODO: Implementiere die dynamische Galerie mit PHP und dateibasierter Speicherung.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelArt Studio | Startseite</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="hero">
            <h1>PixelArt Studio</h1>
            <p>Willkommen im Skeleton-Projekt für die virtuelle Fotoagentur.</p>
            <p>TODO: Begrüßungstext und dynamische Daten aus data/gallery.json ergänzen.</p>
        </section>

        <section class="gallery">
            <h2>Galerie</h2>
            <div class="gallery-grid">
                <!-- TODO: Hier später PHP foreach für Bildkarten einbauen -->
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
