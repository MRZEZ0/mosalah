<?php
declare(strict_types=1);
session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'technicians_attendance';
const DB_USER = 'YOUR_DATABASE_USER';
const DB_PASS = 'YOUR_DATABASE_PASSWORD';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function logged_in(): bool { return isset($_SESSION['user']); }
function require_login(): void { if (!logged_in()) { header('Location: index.php'); exit; } }
function require_admin(): void { require_login(); if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); exit('غير مسموح'); } }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { echo '<div class="notice">'.e($_SESSION['flash']).'</div>'; unset($_SESSION['flash']); }
}
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        (!isset($_POST['csrf'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)$_POST['csrf']))) {
        http_response_code(400); exit('طلب غير صالح');
    }
}
function saturday_week_start(string $date): string {
    $d = new DateTimeImmutable($date);
    // Saturday is day 6 in ISO weekday numbering.
    $daysSinceSaturday = ((int)$d->format('N') + 1) % 7;
    return $d->modify('-'.$daysSinceSaturday.' days')->format('Y-m-d');
}
function day_off_for(string $username, string $date): bool {
    // First full rotation week starts Saturday 2026-12-05:
    // Muhammad: Friday, Yusuf: Saturday. The following week is reversed.
    $anchor = new DateTimeImmutable('2026-12-05');
    $weekStart = new DateTimeImmutable(saturday_week_start($date));
    $weeks = (int) floor(($weekStart->getTimestamp() - $anchor->getTimestamp()) / 604800);
    $even = ($weeks % 2) === 0;
    $weekday = (int)(new DateTimeImmutable($date))->format('N'); // Fri=5, Sat=6
    if ($username === 'mohamed') return $even ? $weekday === 5 : $weekday === 6;
    if ($username === 'youssef') return $even ? $weekday === 6 : $weekday === 5;
    return false;
}
function header_html(string $title): void {
    echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"></head><body><header><div class="wrap top"><strong>إدارة الفنيين</strong>';
    if (logged_in()) echo '<nav><span>'.e($_SESSION['user']['name']).'</span> <a href="password.php">تغيير كلمة المرور</a> <a href="logout.php">خروج</a></nav>';
    echo '</div></header><main class="wrap">';
    show_flash();
}
function footer_html(): void { echo '</main><footer>نظام إدارة الفنيين والحضور</footer></body></html>'; }
