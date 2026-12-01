
<?php

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

// Mengambil URL
$path = $_SERVER["PATH_INFO"] ?? "/user/index";

// Memecah URL menjadi bagian module dan halaman
$segments = array_values(
    array_filter(
        explode("/", trim($path, "/"))
    )
);

$module = $segments[0] ?? "user";
$page = $segments[1] ?? "index";

// Daftar halaman yang diizinkan
$routes = [

    "user/index" => __DIR__ . "/module/user/index.php",

    "user/tambah" => __DIR__ . "/module/user/tambah.php",

    "user/ubah" => __DIR__ . "/module/user/ubah.php"

];

// Menentukan route
$routeKey = $module . "/" . $page;

// Menampilkan template header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";

}

// Menampilkan template footer
include __DIR__ . "/template/footer.php";

?>
