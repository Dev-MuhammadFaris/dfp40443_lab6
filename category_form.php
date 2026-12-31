<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$errors = [];
$name = '';
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $category = $stmt->fetch();

    if (!$category) {
        redirectTo('categories.php');
    }

    $name = $category['name'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $errors[] = 'Nama kategori wajib diisi.';
    }

    if (!$errors) {
        try {
            if ($id) {
    $stmt = $pdo->prepare(
        'UPDATE categories SET name = ? WHERE id = ?'
    );
    $stmt->execute([$name, $id]);
} else {
    $stmt = $pdo->prepare(
        'INSERT INTO categories (name) VALUES (?)'
    );
    $stmt->execute([$name]);
}

redirectTo('categories.php');

            redirectTo('categories.php');
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $errors[] = 'Nama kategori telah digunakan.';
            } else {
                throw $e;
            }
        }
    }
}

$title = 'Tambah Kategori';
require __DIR__ . '/header.php';
?>

<h2>Tambah Kategori</h2>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger">
        <?= escape($error) ?>
    </div>
<?php endforeach; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input
            type="text"
            name="name"
            class="form-control"
            value="<?= escape($name) ?>"
            maxlength="50"
            required
        >
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="categories.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>