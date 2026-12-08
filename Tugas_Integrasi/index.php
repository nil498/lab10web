
<?php

session_start();
ob_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/auth.php";

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar halaman
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus" => __DIR__ . "/module/kategori/hapus.php",

    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

// Halaman yang harus login terlebih dahulu
$protectedRoutes = [
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
    "kategori/hapus",
    "dashboard/index",
    "admin/kelola"
];

// Periksa login
if (in_array($routeKey, $protectedRoutes)) {
    if (!Auth::check()) {
        header("Location: " . BASE_URL . "/auth/login");
        exit;
    }
}

// Periksa role Admin
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

// Tampilkan halaman
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";

?>