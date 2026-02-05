<?php

declare(strict_types=1);

const DB_PATH = __DIR__ . '/../data/app.db';

function get_db(): PDO
{
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $pdo;
}

function migrate(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS obis_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        code TEXT NOT NULL,
        description TEXT NOT NULL,
        unit TEXT NOT NULL,
        format TEXT NOT NULL,
        meter_types TEXT NOT NULL,
        menu TEXT NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS meters (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        serial TEXT NOT NULL UNIQUE,
        location TEXT NOT NULL,
        created_at TEXT NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS readings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        meter_id INTEGER NOT NULL,
        obis_code TEXT NOT NULL,
        value REAL NOT NULL,
        read_at TEXT NOT NULL,
        created_at TEXT NOT NULL,
        FOREIGN KEY (meter_id) REFERENCES meters(id)
    )');
}

function seed(PDO $pdo): void
{
    $count = (int) $pdo->query('SELECT COUNT(*) FROM obis_codes')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO obis_codes (code, description, unit, format, meter_types, menu)
            VALUES (:code, :description, :unit, :format, :meter_types, :menu)');
        foreach (obis_seed_data() as $row) {
            $stmt->execute($row);
        }
    }

    $meterCount = (int) $pdo->query('SELECT COUNT(*) FROM meters')->fetchColumn();
    if ($meterCount === 0) {
        $stmt = $pdo->prepare('INSERT INTO meters (serial, location, created_at)
            VALUES (:serial, :location, :created_at)');
        $now = (new DateTimeImmutable())->format(DateTimeInterface::ATOM);
        $meters = [
            ['serial' => 'EL-0001', 'location' => 'Ankara Depo', 'created_at' => $now],
            ['serial' => 'EL-0002', 'location' => 'İstanbul Merkez', 'created_at' => $now],
            ['serial' => 'EL-0003', 'location' => 'İzmir Şube', 'created_at' => $now],
        ];
        foreach ($meters as $meter) {
            $stmt->execute($meter);
        }
    }

    $readingCount = (int) $pdo->query('SELECT COUNT(*) FROM readings')->fetchColumn();
    if ($readingCount === 0) {
        $stmt = $pdo->prepare('INSERT INTO readings (meter_id, obis_code, value, read_at, created_at)
            VALUES (:meter_id, :obis_code, :value, :read_at, :created_at)');
        $now = new DateTimeImmutable();
        $readings = [
            ['meter_id' => 1, 'obis_code' => '1.8.0', 'value' => 123456.789, 'read_at' => $now->modify('-1 hour')],
            ['meter_id' => 1, 'obis_code' => '1.8.1', 'value' => 45234.123, 'read_at' => $now->modify('-1 hour')],
            ['meter_id' => 2, 'obis_code' => '2.8.0', 'value' => 223456.789, 'read_at' => $now->modify('-2 hours')],
            ['meter_id' => 3, 'obis_code' => '5.8.0', 'value' => 33210.456, 'read_at' => $now->modify('-30 minutes')],
        ];
        foreach ($readings as $reading) {
            $stmt->execute([
                'meter_id' => $reading['meter_id'],
                'obis_code' => $reading['obis_code'],
                'value' => $reading['value'],
                'read_at' => $reading['read_at']->format(DateTimeInterface::ATOM),
                'created_at' => $now->format(DateTimeInterface::ATOM),
            ]);
        }
    }
}

function obis_seed_data(): array
{
    return [
        ['code' => '0.9.2', 'description' => 'Tarih', 'unit' => '-', 'format' => 'yyyy-mm-dd', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '0.9.1', 'description' => 'Saat', 'unit' => '-', 'format' => 'hh:mm:ss', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.8.0', 'description' => 'T Toplam Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.8.1', 'description' => 'T1 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.8.2', 'description' => 'T2 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.8.3', 'description' => 'T3 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.8.4', 'description' => 'T4 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.8.0', 'description' => 'T Toplam Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.8.1', 'description' => 'T1 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.8.2', 'description' => 'T2 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.8.3', 'description' => 'T3 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.8.4', 'description' => 'T4 Tarifesindeki Aktif Enerji', 'unit' => 'kWh', 'format' => '123456.789', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '5.8.0', 'description' => 'Ri Endüktif Reaktif Enerji (+)', 'unit' => 'kVARh', 'format' => '123456.789', 'meter_types' => 'Kombi', 'menu' => 'Menü'],
        ['code' => '6.8.0', 'description' => 'Rc Kapasitif Reaktif (+)', 'unit' => 'kVARh', 'format' => '123456.789', 'meter_types' => 'Kombi', 'menu' => 'Menü'],
        ['code' => '7.8.0', 'description' => 'Ri Endüktif Reaktif (-)', 'unit' => 'kVARh', 'format' => '123456.789', 'meter_types' => 'Kombi', 'menu' => 'Menü'],
        ['code' => '8.8.0', 'description' => 'Rc Kapasitif Reaktif Enerji(-)', 'unit' => 'kVARh', 'format' => '123456.789', 'meter_types' => 'Kombi', 'menu' => 'Menü'],
        ['code' => '1.6.0', 'description' => 'P Maksimum Aktif Güç Demand (+)', 'unit' => 'kW', 'format' => '123.456', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '1.6.0', 'description' => 'P Maksimum Demand Tarih Saati', 'unit' => '-', 'format' => 'yyyy-mm-dd,hh:mm', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.6.0', 'description' => 'P Maksimum Aktif Güç Demand (-)', 'unit' => 'kW', 'format' => '123.456', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
        ['code' => '2.6.0', 'description' => 'P Maksimum Demand Tarih Saati', 'unit' => '-', 'format' => 'yyyy-mm-dd,hh:mm', 'meter_types' => 'Tek Fazlı, Üç Fazlı, Kombi', 'menu' => 'Menü'],
    ];
}

$pdo = get_db();
migrate($pdo);
seed($pdo);
