<?php

// Konfigurasi database
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "lab10_artikel"
];

// Base URL project
define("BASE_URL", "/lab10_php_oop/Tugas_Integrasi");

// Membuat koneksi database
$conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"],
    $config["db_name"]
);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Mengatur karakter database
$conn->set_charset("utf8mb4");

// Fungsi keamanan output HTML
function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>