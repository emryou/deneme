<?php

declare(strict_types=1);

function render_header(string $title): void
{
    echo '<!doctype html>';
    echo '<html lang="tr">';
    echo '<head>';
    echo '<meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . htmlspecialchars($title) . '</title>';
    echo '<link rel="stylesheet" href="/styles.css">';
    echo '</head>';
    echo '<body>';
    echo '<header>';
    echo '<h1>OSOS / OBIS Elektrik Sayaç Paneli</h1>';
    echo '<nav>';
    echo '<a href="/index.php">Özet</a>';
    echo '<a href="/obis.php">OBIS Kodları</a>';
    echo '<a href="/meters.php">Sayaçlar</a>';
    echo '<a href="/readings.php">Okumalar</a>';
    echo '</nav>';
    echo '</header>';
    echo '<main>';
}

function render_footer(): void
{
    echo '</main>';
    echo '</body>';
    echo '</html>';
}
