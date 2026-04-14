<?php

require_once __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function get_setting(string $key, string $default = ''): string
{
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = :k LIMIT 1');
    $stmt->execute(['k' => $key]);
    $row = $stmt->fetch();
    return $row ? (string) $row['setting_value'] : $default;
}

function update_setting(string $key, string $value): void
{
    $sql = 'INSERT INTO settings(setting_key, setting_value) VALUES(:k,:v) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)';
    $stmt = db()->prepare($sql);
    $stmt->execute(['k' => $key, 'v' => $value]);
}

function money(float $value): string
{
    $currency = get_setting('currency_symbol', '₹');
    return $currency . number_format($value, 2);
}

function app_base(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function make_table_qr_url(int $tableId): string
{
    return app_base('customer/index.php?table=' . $tableId);
}

function ensure_folder(string $path): void
{
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

function generate_table_qr(int $tableId): string
{
    ensure_folder(QR_DIR);
    $file = 'table_' . $tableId . '.svg';
    $url = make_table_qr_url($tableId);
    $safe = e($url);
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="220" height="220"><rect width="100%" height="100%" fill="#fff"/><rect x="10" y="10" width="200" height="200" fill="#111" rx="12"/><text x="110" y="98" text-anchor="middle" fill="#fff" font-size="16">Scan for Menu</text><text x="110" y="130" text-anchor="middle" fill="#fff" font-size="11">' . $safe . '</text></svg>';
    file_put_contents(QR_DIR . $file, $svg);
    return 'assets/qr/' . $file;
}

function order_status_badge(string $status): string
{
    $map = ['pending' => 'warning', 'accepted' => 'info', 'rejected' => 'danger', 'billed' => 'success'];
    $cls = $map[$status] ?? 'secondary';
    return '<span class="badge text-bg-' . $cls . '">' . e(ucfirst($status)) . '</span>';
}
