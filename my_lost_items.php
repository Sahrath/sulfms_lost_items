<?php
require_once __DIR__ . '/includes/lost_helpers.php';
$st = getDB()->prepare("SELECT * FROM lost_items WHERE user_id = ? ORDER BY updated_at DESC, id DESC");
$st->execute([currentUserId()]);
$pageTitle = 'My Lost Items — SULFMS';
$activeNav = 'mine';
require __DIR__ . '/includes/header.php';
echo '<div class="container lm"><h1>My Lost Items</h1>';
itemTable($st->fetchAll());
echo '</div>';
require __DIR__ . '/includes/footer.php';
