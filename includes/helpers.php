<?php
/**
 * SULFMS — Shared Helpers
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Safe HTML escaping shorthand.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Format an ISO date nicely for display.
 */
function formatDate(?string $dateStr): string
{
    if (!$dateStr) {
        return '—';
    }
    try {
        return (new DateTime($dateStr))->format('M d, Y');
    } catch (Exception $ex) {
        return e($dateStr);
    }
}

/**
 * Distinct values already used in lost items (form suggestions).
 */
function getFilterOptions(PDO $pdo): array
{
    $distinct = fn(string $col): array => array_column(
        $pdo->query("SELECT DISTINCT `$col` AS val FROM lost_items WHERE `$col` != '' ORDER BY val")->fetchAll(),
        'val'
    );

    return [
        'categories' => $distinct('category'),
        'locations'  => $distinct('lost_location'),
        'colors'     => $distinct('color'),
    ];
}
