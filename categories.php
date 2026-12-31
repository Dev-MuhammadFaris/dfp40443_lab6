<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$rows = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name ASC'
)->fetchAll();

$title = 'Senarai Kategori';
require __DIR__ . '/header.php';
?>

<h2>Senarai Kategori</h2>

<a href="category_form.php" class="btn btn-primary mb-3">
    Add New Category
</a>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Tindakan</th>
    </tr>

    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= escape($row['name']) ?></td>
<td>
    <a href="category_form.php?id=<?= $row['id'] ?>"
       class="btn btn-sm btn-warning">Edit</a>

    <form method="post" action="category_delete.php" class="d-inline">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button type="submit" class="btn btn-sm btn-danger">
            Delete
        </button>
    </form>
</td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>