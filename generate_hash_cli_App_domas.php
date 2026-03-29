<?php
/**
 * GENERATE PASSWORD HASH - MARIPPRO (Interactive CLI)
 * Jalankan: php generate_hash_cli.php
 */

echo "\n";
echo "╔══════════════════════════════════════════╗\n";
echo "║   GENERATE PASSWORD HASH - MARIPPRO     ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

$users = [];

while (true) {
    echo "Masukkan username (atau ketik 'selesai' untuk generate): ";
    $username = trim(fgets(STDIN));

    if (strtolower($username) === 'selesai') {
        if (empty($users)) {
            echo "⚠️  Belum ada user yang dimasukkan!\n\n";
            continue;
        }
        break;
    }

    if (empty($username)) {
        echo "⚠️  Username tidak boleh kosong!\n\n";
        continue;
    }

    echo "Masukkan password untuk '$username': ";
    $password = trim(fgets(STDIN));

    if (empty($password)) {
        echo "⚠️  Password tidak boleh kosong!\n\n";
        continue;
    }

    echo "Role (owner/fasilitator/reviewer/admin) [default: fasilitator]: ";
    $role = trim(fgets(STDIN));
    if (empty($role) || !in_array($role, ['owner', 'fasilitator', 'reviewer', 'admin'])) {
        $role = 'fasilitator';
    }

    $users[] = [
        'username' => $username,
        'password' => $password,
        'role'     => $role,
    ];

    echo "✅ User '$username' ditambahkan!\n\n";
}

echo "\n";
echo "╔══════════════════════════════════════════╗\n";
echo "║         HASIL SQL QUERY                 ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

foreach ($users as $user) {
    $hash = password_hash($user['password'], PASSWORD_DEFAULT);

    echo "-- User: {$user['username']} | Role: {$user['role']}\n";
    echo "\n";
    echo "-- [INSERT] Kalau user BELUM ada di mr_user:\n";
    echo "INSERT INTO mr_user (username, password, role, status_user, is_rangkap)\n";
    echo "VALUES ('{$user['username']}', '$hash', '{$user['role']}', 1, NULL);\n";
    echo "\n";
    echo "-- [UPDATE] Kalau user SUDAH ada di mr_user:\n";
    echo "UPDATE mr_user SET password = '$hash', role = '{$user['role']}' WHERE username = '{$user['username']}';\n";
    echo "\n" . str_repeat("─", 60) . "\n\n";
}

echo "✅ Selesai! Copy SQL di atas dan jalankan di DBeaver.\n";
echo "⚠️  Jangan simpan file ini di server!\n\n";
