<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/layout.php';

$pdo = get_db();
$readings = $pdo->query('SELECT meters.serial, meters.location, readings.obis_code, readings.value, readings.read_at
    FROM readings
    JOIN meters ON meters.id = readings.meter_id
    ORDER BY readings.read_at DESC')->fetchAll(PDO::FETCH_ASSOC);

render_header('Okumalar');
?>
<section class="card">
    <h2>Sayaç Okumaları</h2>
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
        <?php foreach ($readings as $reading): ?>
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
</section>
<?php
render_footer();
