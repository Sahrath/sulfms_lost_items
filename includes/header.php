<?php
/**
 * Shared Header & Top Navigation — SULFMS Lost Item Module
 * Expects $pageTitle, $pageDesc, $activeNav to be optionally defined.
 */
$pageTitle = $pageTitle ?? 'Lost Item Management — SULFMS';
$pageDesc  = $pageDesc ?? 'Smart Lost and Found Management System — Report and manage lost items.';
$activeNav = $activeNav ?? 'mine';

$navItems = [
    ['id' => 'report', 'href' => 'lost_form.php', 'label' => 'Report Lost'],
    ['id' => 'mine', 'href' => 'my_lost_items.php', 'label' => 'My Lost Items'],
    ['id' => 'history', 'href' => 'lost_history.php', 'label' => 'History'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230f766e'/%3E%3Ccircle cx='14.5' cy='14.5' r='6.5' fill='none' stroke='%23ffffff' stroke-width='2.4'/%3E%3Cpath d='m20 20 4.5 4.5' stroke='%23ffffff' stroke-width='2.4' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="my_lost_items.php" class="brand" aria-label="SULFMS Home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-3.5-3.5"></path>
            <path d="M8.5 11.2 10.3 13l3.4-3.6"></path>
          </svg>
        </span>
        <span class="brand-copy">
          <span class="brand-name">SULFMS</span>
          <span class="brand-sub">Lost Items</span>
        </span>
      </a>

      <nav class="main-nav" id="mainNav" aria-label="Primary navigation">
        <?php foreach ($navItems as $navItem): ?>
          <a href="<?= e($navItem['href']) ?>"
             class="nav-link<?= $activeNav === $navItem['id'] ? ' is-active' : '' ?>"
             <?= $activeNav === $navItem['id'] ? 'aria-current="page"' : '' ?>>
            <?= e($navItem['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </header>

  <main class="page-main">
