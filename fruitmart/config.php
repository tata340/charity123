<?php
// ================================================
// config.php  –  FruitMart Ltd
// ================================================
// ⚙️  EDIT THESE TO MATCH YOUR SERVER:
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
define('DB_NAME', 'fruitmart_db');

define('SITE_TITLE',    'FruitMart Ltd');
define('SITE_SUBTITLE', 'Fruit E-Commerce Management System');
define('CURRENCY',      'RWF');

// ── DB Connection ─────────────────────────────
function db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="font-family:sans-serif;padding:2rem;color:#c00;background:#fee;border-radius:8px;margin:2rem">
                <strong>Database connection failed:</strong> '
                . htmlspecialchars($conn->connect_error)
                . '<br><small>Check credentials in config.php</small></div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

// ── Security helpers ──────────────────────────
function clean(string $val): string {
    return db()->real_escape_string(htmlspecialchars(strip_tags(trim($val))));
}

// ── Formatting ────────────────────────────────
function money(float $n): string {
    return CURRENCY . ' ' . number_format($n, 0);
}

function dateHuman(string $d): string {
    return $d ? date('d M Y', strtotime($d)) : '—';
}

// ── Flash messages ────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

function flash(string $type, string $msg): void {
    $_SESSION['flash'] = compact('type', 'msg');
}

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
?>
