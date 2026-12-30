<?php
require_once __DIR__ . '/includes/lost_helpers.php';
$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);
$fields = ['item_name' => 'Item Name', 'category' => 'Category', 'color' => 'Color', 'lost_location' => 'Lost Location', 'lost_date' => 'Lost Date', 'description' => 'Description'];
$max = ['item_name' => 150, 'category' => 100, 'color' => 60, 'lost_location' => 150, 'lost_date' => 10, 'description' => 2000];
$item = $id ? myItem($pdo, $id) : array_fill_keys(array_keys($fields), '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    foreach ($fields as $k => $label) {
        $item[$k] = mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max[$k]);
        if ($item[$k] === '' && $k !== 'description') $error = "$label is required.";
    }
    $d = DateTime::createFromFormat('Y-m-d', $item['lost_date']);
    if (!$error && (!$d || $d->format('Y-m-d') !== $item['lost_date'] || $item['lost_date'] > date('Y-m-d'))) {
        $error = 'Enter a valid lost date (not in the future).';
    }
    if (!$error) {
        try {
            $image = saveImage($_FILES['image'] ?? []);
            $values = array_map(fn($k) => $item[$k], array_keys($fields));
            $pdo->beginTransaction();
            if ($id) {
                $sql = 'UPDATE lost_items SET item_name=?, category=?, color=?, lost_location=?, lost_date=?, description=?, image=COALESCE(?, image) WHERE id=? AND user_id=?';
                $pdo->prepare($sql)->execute([...$values, $image, $id, currentUserId()]);
            } else {
                $sql = 'INSERT INTO lost_items (item_name, category, color, lost_location, lost_date, description, image, user_id) VALUES (?,?,?,?,?,?,?,?)';
                $pdo->prepare($sql)->execute([...$values, $image, currentUserId()]);
                $id = (int)$pdo->lastInsertId();
            }
            if ($image) $pdo->prepare('INSERT INTO lost_images (lost_item_id, image_path) VALUES (?, ?)')->execute([$id, $image]);
            $pdo->commit();
            header("Location: view_lost.php?id=$id&saved=1");
            exit;
        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $ex instanceof PDOException ? 'Could not save. Please try again.' : $ex->getMessage();
        }
    }
}
$options = getFilterOptions($pdo);
$lists = ['category' => $options['categories'] ?? [], 'color' => $options['colors'] ?? [], 'lost_location' => $options['locations'] ?? []];
$pageTitle = ($id ? 'Edit' : 'Report') . ' Lost Item — SULFMS';
$activeNav = 'report';
require __DIR__ . '/includes/header.php';
?>
<div class="container lm">
  <h1><?= $id ? 'Edit Lost Item' : 'Lost Item Form' ?></h1>
  <?php if ($error): ?><p class="lm-error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="lm-form">
    <?= csrfField() ?>
    <?php foreach ($fields as $k => $label): ?>
      <label><?= $label ?>
        <?php if ($k === 'description'): ?>
          <textarea name="description" rows="4" maxlength="2000"><?= e($item[$k]) ?></textarea>
        <?php else: ?>
          <input name="<?= $k ?>" type="<?= $k === 'lost_date' ? 'date' : 'text' ?>" value="<?= e($item[$k]) ?>" maxlength="<?= $max[$k] ?>" required
            <?= isset($lists[$k]) ? "list=\"list_$k\"" : '' ?> <?= $k === 'lost_date' ? 'max="' . date('Y-m-d') . '"' : '' ?>>
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
    <?php foreach ($lists as $k => $vals): ?>
      <datalist id="list_<?= $k ?>"><?php foreach ($vals as $v): ?><option value="<?= e($v) ?>"><?php endforeach; ?></datalist>
    <?php endforeach; ?>
    <label>Image (JPG/PNG/WEBP, max 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
    <button class="btn btn-primary"><?= $id ? 'Save Changes' : 'Register Lost Item' ?></button>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php';
