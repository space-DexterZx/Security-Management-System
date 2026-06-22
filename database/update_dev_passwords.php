<?php
// Run this once locally to set proper password hashes for dev accounts
// php database/update_dev_passwords.php

require __DIR__ . '/../php-app/config/db.php';

$accounts = [
    'officer1'     => 'officer123',
    'supervisor1'  => 'supervisor123',
    'admin'        => 'admin123',
    'viewer1'      => 'admin123',
    'chairman'     => 'chairman',
    'deputy'       => 'deputy',
    'hr_manager'   => 'hr_manager',
];

foreach ($accounts as $username => $plain) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);
    echo "Updated $username\n";
}

echo "Done. You can now login with the passwords above.\n";
