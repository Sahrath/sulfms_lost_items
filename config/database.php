<?php
/**
 * SULFMS — Database Configuration (XAMPP MySQL via PDO)
 *
 * Default credentials match a fresh XAMPP installation:
 *   Host:     localhost (or 127.0.0.1)
 *   Database: sulfms_db
 *   Username: root
 *   Password: "" (empty)
 *
 * To integrate with teammates' existing database, simply update
 * DB_NAME and (if column names differ) adjust the SQL in this module.
 */

define('DB_HOST', getenv('SULFMS_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('SULFMS_DB_PORT') ?: '3306');
define('DB_NAME', getenv('SULFMS_DB_NAME') ?: 'sulfms_db');
define('DB_USER', getenv('SULFMS_DB_USER') ?: 'root');
define('DB_PASS', getenv('SULFMS_DB_PASS') !== false ? getenv('SULFMS_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO database connection instance.
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        $safeError = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        $dbName = htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8');
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Setup Required — SULFMS</title>
  <style>
    body { margin:0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background:#f7f8fa; color:#111827; display:grid; place-items:center; min-height:100vh; padding:24px; }
    .card { max-width:560px; width:100%; background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:32px; box-shadow:0 10px 30px rgba(17,24,39,.06); }
    h1 { margin:0 0 8px; font-size:1.35rem; color:#0f766e; }
    p { color:#4b5563; line-height:1.6; margin:0 0 16px; font-size:.95rem; }
    ol { margin:0 0 18px; padding-left:20px; color:#374151; line-height:1.75; font-size:.92rem; }
    code { background:#f3f4f6; padding:2px 6px; border-radius:5px; font-size:.85em; color:#0f172a; }
    .err { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 14px; border-radius:10px; font-size:.84rem; font-family:monospace; word-break:break-word; }
  </style>
</head>
<body>
  <div class="card">
    <h1>MySQL Database Connection Required</h1>
    <p>Could not connect to database <code>{$dbName}</code>. Please complete these quick XAMPP setup steps:</p>
    <ol>
      <li>Start <strong>Apache</strong> and <strong>MySQL</strong> in the XAMPP Control Panel.</li>
      <li>Open <code>http://localhost/phpmyadmin</code>.</li>
      <li>Import <code>database/schema.sql</code> (it creates <code>sulfms_db</code>, <code>lost_items</code>, <code>lost_images</code>, and sample lost item records).</li>
      <li>Verify credentials in <code>config/database.php</code> (default: <code>root</code> with blank password).</li>
    </ol>
    <div class="err">{$safeError}</div>
  </div>
</body>
</html>
HTML;
        exit;
    }
}
