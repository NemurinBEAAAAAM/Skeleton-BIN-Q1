<?php
// pixelart-studio/includes/functions.php
// TODO: Hilfsfunktionen für Sanitization, Dateizugriff, CSRF und Session-Handling implementieren.

function sanitize_text(string $text): string
{
    return htmlspecialchars(trim($text), ENT_QUOTES, 'UTF-8');
}

function read_json_file(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }

    $content = file_get_contents($path);
    return json_decode($content, true) ?? [];
}

function write_json_file(string $path, array $data): bool
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json) !== false;
}
