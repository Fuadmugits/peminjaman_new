<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    echo "MySQL OK\n";
    $pdo->exec('CREATE DATABASE IF NOT EXISTS peminjaman_barang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "Database peminjaman_barang: READY\n";
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
