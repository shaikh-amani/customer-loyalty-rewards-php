<?php
require_once __DIR__ . '/config.php';

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header("Location: {$url}"); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400); exit('Invalid request token. Go back and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array {
    $u = current_user(); if (!$u) redirect('login.php'); return $u;
}
function require_admin(): array {
    $u = require_login(); if ($u['role'] !== 'admin') { http_response_code(403); exit('Access denied.'); } return $u;
}
function balance(int $userId): int {
    $s = db()->prepare('SELECT COALESCE(SUM(points),0) FROM point_transactions WHERE user_id=?');
    $s->execute([$userId]); return (int)$s->fetchColumn();
}
function flash(string $message): void { $_SESSION['flash'] = $message; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { echo '<div class="alert alert-info">'.e($_SESSION['flash']).'</div>'; unset($_SESSION['flash']); }
}
function page_start(string $title): void {
    $u = current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"></head><body><nav class="navbar navbar-expand-lg navbar-dark"><div class="container"><a class="navbar-brand" href="index.php">Loyalty Rewards</a><div class="ms-auto d-flex gap-3 align-items-center">';
    if ($u) {
        echo '<span class="text-white">'.e($u['name']).'</span><a class="nav-link text-white" href="dashboard.php">Dashboard</a>';
        if ($u['role']==='admin') echo '<a class="nav-link text-white" href="admin.php">Admin</a>';
        echo '<a class="nav-link text-white" href="logout.php">Logout</a>';
    } else echo '<a class="nav-link text-white" href="login.php">Login</a><a class="nav-link text-white" href="register.php">Register</a>';
    echo '</div></div></nav><main class="container py-4">';
    show_flash();
}
function page_end(): void { echo '</main><footer class="text-center py-4">Customer Loyalty Rewards System · Academic project</footer></body></html>'; }
