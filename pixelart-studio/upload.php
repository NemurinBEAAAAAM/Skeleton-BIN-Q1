<?php
// pixelart-studio/upload.php
// TODO: Upload-Formular anlegen und den Upload in den Ordner uploads/ ermöglichen.
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelArt Studio | Upload</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="upload">
            <h1>Neues Bild hochladen</h1>
            <p>TODO: Dateiupload mit PHP und dateibasierter Speicherung erstellen.</p>

            <form action="upload.php" method="post" enctype="multipart/form-data">
                <label for="photo">Foto auswählen</label>
                <input type="file" id="photo" name="photo">

                <label for="title">Titel</label>
                <input type="text" id="title" name="title" placeholder="Bildtitel">

                <label for="description">Beschreibung</label>
                <textarea id="description" name="description" rows="4" placeholder="Beschreibung"></textarea>

                <button type="submit">Hochladen</button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
