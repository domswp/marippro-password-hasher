/**
 * GENERATE PASSWORD HASH - MARIPPRO (Interactive CLI)
 * Versi Rust - Jalankan: cargo run
 */

use bcrypt::{hash, DEFAULT_COST};
use std::io::{self, Write};

struct User {
    username: String,
    password: String,
    role: String,
}

fn read_line(prompt: &str) -> String {
    print!("{}", prompt);
    io::stdout().flush().unwrap();
    let mut input = String::new();
    io::stdin().read_line(&mut input).unwrap();
    input.trim().to_string()
}

fn main() {
    println!();
    println!("╔══════════════════════════════════════════╗");
    println!("║   GENERATE PASSWORD HASH - MARIPPRO     ║");
    println!("╚══════════════════════════════════════════╝");
    println!();

    let mut users: Vec<User> = Vec::new();

    loop {
        let username = read_line("Masukkan username (atau ketik 'selesai' untuk generate): ");

        if username.to_lowercase() == "selesai" {
            if users.is_empty() {
                println!("⚠️  Belum ada user yang dimasukkan!\n");
                continue;
            }
            break;
        }

        if username.is_empty() {
            println!("⚠️  Username tidak boleh kosong!\n");
            continue;
        }

        let password = read_line(&format!("Masukkan password untuk '{}': ", username));

        if password.is_empty() {
            println!("⚠️  Password tidak boleh kosong!\n");
            continue;
        }

        let role_input = read_line("Role (owner/fasilitator/reviewer/admin) [default: fasilitator]: ");
        let valid_roles = ["owner", "fasilitator", "reviewer", "admin"];
        let role = if valid_roles.contains(&role_input.as_str()) {
            role_input
        } else {
            "fasilitator".to_string()
        };

        println!("✅ User '{}' ditambahkan!\n", username);

        users.push(User { username, password, role });
    }

    println!();
    println!("╔══════════════════════════════════════════╗");
    println!("║         HASIL SQL QUERY                 ║");
    println!("╚══════════════════════════════════════════╝");
    println!();

    for user in &users {
        let hash_result = hash(&user.password, DEFAULT_COST)
            .expect("Gagal melakukan hashing password");

        println!("-- User: {} | Role: {}", user.username, user.role);
        println!();
        println!("-- [INSERT] Kalau user BELUM ada di mr_user:");
        println!("INSERT INTO mr_user (username, password, role, status_user, is_rangkap)");
        println!("VALUES ('{}', '{}', '{}', 1, NULL);", user.username, hash_result, user.role);
        println!();
        println!("-- [UPDATE] Kalau user SUDAH ada di mr_user:");
        println!(
            "UPDATE mr_user SET password = '{}', role = '{}' WHERE username = '{}';",
            hash_result, user.role, user.username
        );
        println!();
        println!("{}", "─".repeat(60));
        println!();
    }

    println!("✅ Selesai! Copy SQL di atas dan jalankan di DBeaver.");
    println!("⚠️  Jangan simpan file ini di server!\n");
}
