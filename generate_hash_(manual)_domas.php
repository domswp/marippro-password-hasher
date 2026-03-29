<?php
/**
 * GENERATE PASSWORD HASH - MARIPPRO
 * Jalankan di terminal: php generate_hash.php
 * 
 * ⚠️ JANGAN upload file ini ke server!
 * Jalankan HANYA di laptop secara offline/lokal.
 */

// ============================================================
// 👇 BAGIAN YANG PERLU DIUBAH — isi username & password kamu
// ============================================================
$passwords = [
    'username_kontrak1' => 'password_kontrak1',
    'username_kontrak2' => 'password_kontrak2',
    // Tambah baris baru di sini kalau ada lebih banyak user:
    // 'username_kontrak3' => 'password_kontrak3',
];
// ============================================================
// 👆 SAMPAI SINI SAJA YANG PERLU DIUBAH
// ============================================================

echo "\n=== HASIL HASH PASSWORD MARIPPRO ===\n\n";

foreach ($passwords as $username => $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    echo "Username : $username\n";
    echo "Password : $password\n";
    echo "Hash     : $hash\n";
    echo "\n";
    echo "-- Kalau user BELUM ada di mr_user (INSERT) --\n";
    echo "-- Ganti role sesuai kebutuhan: owner / fasilitator / reviewer / admin --\n";
    echo "INSERT INTO mr_user (username, password, role, status_user, is_rangkap)\n";
    echo "VALUES ('$username', '$hash', 'fasilitator', 1, NULL);\n";
    echo "\n";
    echo "-- Kalau user SUDAH ada di mr_user tapi belum punya password (UPDATE) --\n";
    echo "UPDATE mr_user SET password = '$hash' WHERE username = '$username';\n";
    echo "\n" . str_repeat("=", 60) . "\n\n";
}

echo "Selesai! Copy SQL di atas dan jalankan di DBeaver.\n\n";
?>
