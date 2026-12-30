<?php
require_once __DIR__ . '/includes/lost_helpers.php';
$st = getDB()->prepare("SELECT * FROM lost_items WHERE user_id = ? AND status IN ('Recovered','Closed') ORDER BY updated_at DESC, id DESC");
$st->execute([currentUserId()]);
$pageTitle = 'Lost Item History — SULFMS';
$activeNav = 'history';
require __DIR__ . '/includes/header.php';
echo '<div class="container lm"><h1>Lost Item History</h1>';
itemTable($st->fetchAll());
echo '</div>';
require __DIR__ . '/includes/footer.php';
