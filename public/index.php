<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/layout.php';

$pdo = get_db();

$meterCount = (int) $pdo->query('SELECT COUNT(*) FROM meters')->fetchColumn();
$obisCount = (int) $pdo->query('SELECT COUNT(*) FROM obis_codes')->fetchColumn();
$readingCount = (int) $pdo->query('SELECT COUNT(*) FROM readings')->fetchColumn();

$latestReadings = $pdo->query('SELECT meters.serial, meters.location, readings.obis_code, readings.value, readings.read_at
    FROM readings
    JOIN meters ON meters.id = readings.meter_id
    ORDER BY readings.read_at DESC
    LIMIT 6')->fetchAll(PDO::FETCH_ASSOC);

render_header('Özet');
?>
<section class="grid">
    <div class="card">
        <div class="kpi"><?= number_format($meterCount) ?></div>
        <div class="kpi-label">Kayıtlı Sayaç</div>
    </div>
    <div class="card">
        <div class="kpi"><?= number_format($obisCount) ?></div>
        <div class="kpi-label">OBIS Kodu</div>
    </div>
    <div class="card">
        <div class="kpi"><?= number_format($readingCount) ?></div>
        <div class="kpi-label">Toplam Okuma</div>
    </div>
</section>

<section class="card">
    <h2>Son Okumalar</h2>
    <table>
        <thead>
        <tr>
            <th>Sayaç</th>
            <th>Lokasyon</th>
            <th>OBIS Kodu</th>
            <th>Değer</th>
            <th>Okuma Zamanı</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($latestReadings as $reading): ?>
            <tr>
                <td><?= htmlspecialchars($reading['serial']) ?></td>
                <td><?= htmlspecialchars($reading['location']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($reading['obis_code']) ?></span></td>
                <td><?= number_format((float) $reading['value'], 3, ',', '.') ?></td>
                <td><?= htmlspecialchars($reading['read_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="note">Veriler örnek amaçlıdır. Gerçek okumalar CSV aktarımı veya API entegrasyonu ile gelecektir.</p>
</section>
<?php
render_footer();
