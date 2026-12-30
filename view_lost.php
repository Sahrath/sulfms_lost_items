<?php
require_once __DIR__ . '/includes/lost_helpers.php';
$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);
$item = myItem($pdo, $id);
$st = $pdo->prepare('SELECT image_path, uploaded_at FROM lost_images WHERE lost_item_id = ? ORDER BY id DESC');
$st->execute([$id]);
$images = $st->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM lost_items WHERE id = ? AND user_id = ?')->execute([$id, currentUserId()]);
        foreach ($images as $img) {
            $file = __DIR__ . '/' . $img['image_path'];
            if (str_starts_with($img['image_path'], 'uploads/lost/') && is_file($file)) unlink($file);
        }
        header('Location: my_lost_items.php');
        exit;
    }
    if (in_array($_POST['status'] ?? '', LOST_STATUSES, true)) {
        $pdo->prepare('UPDATE lost_items SET status = ? WHERE id = ? AND user_id = ?')->execute([$_POST['status'], $id, currentUserId()]);
    }
    header("Location: view_lost.php?id=$id&saved=1");
    exit;
}
$pageTitle = $item['item_name'] . ' — SULFMS';
$activeNav = 'mine';
require __DIR__ . '/includes/header.php';
?>
<div class="container lm">
  <?php if (isset($_GET['saved'])): ?><p class="lm-ok">Saved.</p><?php endif; ?>
  <h1><?= e($item['item_name']) ?></h1>
  <?php if ($item['image']): ?><img class="lm-photo" src="<?= e($item['image']) ?>" alt="<?= e($item['item_name']) ?>"><?php endif; ?>
  <dl class="lm-dl">
    <?php foreach (['category' => 'Category', 'color' => 'Color', 'lost_location' => 'Lost Location', 'lost_date' => 'Lost Date', 'description' => 'Description', 'status' => 'Status', 'created_at' => 'Registered', 'updated_at' => 'Last updated'] as $k => $label): ?>
      <dt><?= $label ?></dt><dd><?= e($item[$k]) ?: '—' ?></dd>
    <?php endforeach; ?>
  </dl>
  <form method="post" class="lm-row">
    <?= csrfField() ?>
    <select name="status"><?php foreach (LOST_STATUSES as $s): ?><option <?= $s === $item['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
    <button class="btn btn-secondary">Update Status</button>
  </form>
  <div class="lm-row">
    <a class="btn btn-secondary" href="edit_lost.php?id=<?= $id ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Delete this item?')">
      <?= csrfField() ?><button class="btn btn-ghost" name="action" value="delete">Delete</button>
    </form>
  </div>
  <?php if (count($images) > 1): ?>
    <h2>Image history</h2>
    <div class="lm-row"><?php foreach ($images as $img): ?><img class="lm-thumb" src="<?= e($img['image_path']) ?>" alt=""><?php endforeach; ?></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php';
