<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

if ($argc < 2) {
    fwrite(STDERR, "Kullanım: php scripts/import_readings.php <dosya.csv>\n");
    exit(1);
}

$path = $argv[1];
if (!is_readable($path)) {
    fwrite(STDERR, "Dosya okunamadı: {$path}\n");
    exit(1);
}

$pdo = get_db();

$insertMeter = $pdo->prepare('INSERT OR IGNORE INTO meters (serial, location, created_at) VALUES (:serial, :location, :created_at)');
$selectMeter = $pdo->prepare('SELECT id FROM meters WHERE serial = :serial');
$insertReading = $pdo->prepare('INSERT INTO readings (meter_id, obis_code, value, read_at, created_at)
    VALUES (:meter_id, :obis_code, :value, :read_at, :created_at)');

$handle = fopen($path, 'r');
if ($handle === false) {
    fwrite(STDERR, "Dosya açılamadı: {$path}\n");
    exit(1);
}

$header = fgetcsv($handle);
if ($header === false) {
    fwrite(STDERR, "CSV başlığı bulunamadı.\n");
    exit(1);
}

$expected = ['meter_serial', 'location', 'obis_code', 'value', 'read_at'];
if (array_map('strtolower', $header) !== $expected) {
    fwrite(STDERR, "CSV başlığı şu olmalı: " . implode(',', $expected) . "\n");
    exit(1);
}

$now = (new DateTimeImmutable())->format(DateTimeInterface::ATOM);
$imported = 0;

while (($row = fgetcsv($handle)) !== false) {
    [$serial, $location, $obisCode, $value, $readAt] = $row;

    $insertMeter->execute([
        'serial' => $serial,
        'location' => $location,
        'created_at' => $now,
    ]);

    $selectMeter->execute(['serial' => $serial]);
    $meterId = (int) $selectMeter->fetchColumn();

    $insertReading->execute([
        'meter_id' => $meterId,
        'obis_code' => $obisCode,
        'value' => (float) $value,
        'read_at' => $readAt,
        'created_at' => $now,
    ]);

    $imported++;
}

fclose($handle);

echo "{$imported} kayıt içe aktarıldı.\n";
