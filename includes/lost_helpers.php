<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

const LOST_STATUSES = ['Pending', 'Searching', 'Matched', 'Recovered', 'Closed'];

// Replaced by the team's login module: it only needs to set $_SESSION['user_id'].
function currentUserId(): int { return (int)($_SESSION['user_id'] ?? 1); }

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function checkCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Session expired or upload too large. Go back and try again.');
    }
}
function myItem(PDO $pdo, int $id): array
{
    $st = $pdo->prepare('SELECT * FROM lost_items WHERE id = ? AND user_id = ?');
    $st->execute([$id, currentUserId()]);
    $row = $st->fetch();
    if (!$row) { http_response_code(404); exit('Item not found. <a href="my_lost_items.php">Back</a>'); }
    return $row;
}
// Returns the saved relative path, or null when no file was chosen.
function saveImage(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Image upload failed (max 2 MB).');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) throw new RuntimeException('Only JPG, PNG or WEBP images.');
    $path = 'uploads/lost/' . bin2hex(random_bytes(12)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {
        throw new RuntimeException('Could not save image. Check uploads/lost permissions.');
    }
    return $path;
}
function itemTable(array $rows): void
{
    if (!$rows) { echo '<p>No items yet.</p>'; return; }
    echo '<div class="lm-scroll"><table class="lm-table"><tr><th>Photo</th><th>Item</th><th>Lost date</th><th>Status</th><th>Updated</th></tr>';
    foreach ($rows as $r) {
        echo '<tr><td>' . ($r['image'] ? '<img src="' . e($r['image']) . '" alt="">' : '—') . '</td>'
           . '<td><a href="view_lost.php?id=' . (int)$r['id'] . '">' . e($r['item_name']) . '</a></td>'
           . '<td>' . formatDate($r['lost_date']) . '</td><td>' . e($r['status']) . '</td><td>' . formatDate($r['updated_at']) . '</td></tr>';
    }
    echo '</table></div>';
}
