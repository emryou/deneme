<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/layout.php';

$pdo = get_db();
$codes = $pdo->query('SELECT code, description, unit, format, meter_types, menu FROM obis_codes ORDER BY code')->fetchAll(PDO::FETCH_ASSOC);

render_header('OBIS Kodları');
?>
<section class="card">
    <h2>OBIS Kodları</h2>
    <table>
        <thead>
        <tr>
            <th>Kod</th>
            <th>Açıklama</th>
            <th>Birim</th>
            <th>Biçim</th>
            <th>Uyumlu Sayaçlar</th>
            <th>Menü</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($codes as $code): ?>
            <tr>
                <td><span class="badge"><?= htmlspecialchars($code['code']) ?></span></td>
                <td><?= htmlspecialchars($code['description']) ?></td>
                <td><?= htmlspecialchars($code['unit']) ?></td>
                <td><?= htmlspecialchars($code['format']) ?></td>
                <td><?= htmlspecialchars($code['meter_types']) ?></td>
                <td><?= htmlspecialchars($code['menu']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php
render_footer();
