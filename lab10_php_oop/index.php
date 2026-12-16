<?php
// Front controller + router (whitelist) + autentikasi (Praktikum 11)
ob_start();          // supaya header("Location: ...") tetap bisa dipakai di modul
session_start();     // harus sebelum output apa pun

define("BASE_URL", "/lab10_php_oop");   // sesuaikan dengan nama folder

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

$routeKey = $module . "/" . $page;

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
];

// Route yang wajib role admin
$adminRoutes = ["admin/kelola"];

// Pemeriksaan akses di sisi server, sebelum template menghasilkan output
if (isset($routes[$routeKey])) {
    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole("admin");
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
