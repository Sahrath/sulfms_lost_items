<?php
if (empty($_GET['id'])) { header('Location: my_lost_items.php'); exit; }
require __DIR__ . '/lost_form.php';
