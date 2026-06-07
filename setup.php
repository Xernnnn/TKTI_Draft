<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
try {
    // Otomatis membuat file wisata.db di folder project
    $db = new PDO('sqlite:wisata.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Membuat tabel destinasi beserta kolom indikator/vektor (berisi angka 1 atau 0)
    $query = "CREATE TABLE IF NOT EXISTS destinasi (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama_tempat TEXT,
        lokasi TEXT,
        deskripsi TEXT,
        is_pantai INTEGER,
        is_alam INTEGER,
        is_budaya INTEGER,
        is_pegunungan INTEGER
    )";
    $db->exec($query);

    echo "Aman! Database wisata.db dan tabel destinasi berhasil dibuat.";
} catch (PDOException $e) {
    echo "Gagal total: " . $e->getMessage();
}
?>