
# PixelArt Studio – Haupt-Repository & Unterrichtsmaterialien

Willkommen im Haupt-Repository für das begleitende Jahresprojekt **„PixelArt Studio“** im Fach **BIN (Informatiksysteme als Arbeitsmittel nutzen, anpassen und verstehen)** für die 12. Klasse (Qualifikationsphase Q1 / BG).

Dieses Repository dient als zentrale Anlaufstelle für Lehrkräfte sowie Schülerinnen und Schüler. Es verknüpft die didaktische Jahresplanung über 25 Unterrichtswochen (UW) mit der praktischen Umsetzung im begleiteten Schüler-Projektordner.

---

## 📋 Übersicht & Pädagogisches Konzept

Das Projekt ist auf das **selbstorganisierte Lernen (SOL)** ausgelegt. Schülerinnen und Schüler entwickeln in Partnerarbeit über das gesamte Schuljahr hinweg ein vollständiges, dynamisches Webportal für eine fiktive Fotoagentur (*PixelArt Studio*).

### 🛠️ Technologiestack & Einschränkungen
* **Frontend:** Semantisches HTML5, CSS3 (Flexbox, CSS Grid, Media Queries, Animationen).
* **Backend:** Server-Side Rendering mit PHP 8.
* **Datenhaltung:** **Ausschließlich dateibasiert** (`.txt`, `.json`, Datei-Uploads).
* ⚠️ **Wichtiger Hinweis:** Es werden **keine Datenbanken (wie MySQL, SQLite etc.)** verwendet. Sämtliche Persistenz wird über PHP File I/O umgesetzt.

---

## 📁 Repository-Struktur

```text
.
├── README.md                          # Diese Haupt-Projektbeschreibung
└── pixelart-studio/                   # Das eigentliche Starter-Repository (Skeleton)
        ├── css/                       # Stylesheets (Basis, Layout, Responsive)
        ├── data/                      # Dateibasierte Datenspeicher (JSON, TXT)
        ├── uploads/                   # Ordner für hochgeladene Fotodateien
        ├── includes/                  # Wiederverwendbare PHP-Module (Header, Footer, Funct.)
        ├── index.php                  # Startseite / Dynamische Galerie
        ├── profile.php                # Team-/Profilseite
        ├── contact.php                # Kontaktformular & Verarbeitung
        ├── upload.php                 # Bild-Upload (Session-geschützt)
        ├── login.php                  # Session-basierte Login-Simulation
        └── README.md                  # Schüler-Arbeitsanweisungen & TODOs
