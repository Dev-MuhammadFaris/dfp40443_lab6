<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
// LEFT JOIN mengekalkan kategori tanpa peralatan | keeps categories without equipment
$rows = $pdo->query(
 'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
 FROM categories c
 LEFT JOIN equipment e ON e.category_id = c.id
 GROUP BY c.id, c.name
 ORDER BY units DESC'
)->fetchAll();
$title = 'Laporan Mengikut Kategori';
// Top 5 most borrowed equipment
$topItems = $pdo->query(
    'SELECT e.name, SUM(li.quantity) AS total_borrowed
     FROM equipment e
     JOIN loan_items li ON e.id = li.equipment_id
     GROUP BY e.id, e.name
     ORDER BY total_borrowed DESC
     LIMIT 5'
)->fetchAll();
require __DIR__ . '/header.php';
?>
<table class="table">
 <tr><th>Kategori</th><th>Jenis peralatan</th><th>Jumlah unit</th></tr>
 <?php foreach ($rows as $row): ?>
 <tr>
 <td><?= escape($row['name']) ?></td>
 <td><?= $row['types'] ?></td>
 <td><?= $row['units'] ?></td>
 </tr>
 <?php endforeach; ?>
</table>
<h3 class="mt-4">Top 5 Most Borrowed Equipment</h3>

<table class="table">
    <tr>
        <th>Nama Peralatan</th>
        <th>Jumlah Dipinjam</th>
    </tr>

    <?php foreach ($topItems as $item): ?>
    <tr>
        <td><?= escape($item['name']) ?></td>
        <td><?= $item['total_borrowed'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/footer.php'; ?>