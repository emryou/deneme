<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/layout.php';

$pdo = get_db();
$meters = $pdo->query('SELECT id, serial, location, created_at FROM meters ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

render_header('Sayaçlar');
?>
<section class="card">
    <h2>Sayaç Envanteri</h2>
    <table>
        <thead>
        <tr>
            <th>Seri No</th>
            <th>Lokasyon</th>
            <th>Kayıt Tarihi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($meters as $meter): ?>
            <tr>
                <td><?= htmlspecialchars($meter['serial']) ?></td>
                <td><?= htmlspecialchars($meter['location']) ?></td>
                <td><?= htmlspecialchars($meter['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php
render_footer();
