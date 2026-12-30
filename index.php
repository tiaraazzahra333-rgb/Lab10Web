<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/functions.php";
session_start();

// BASE otomatis mengikuti nama folder project
$base = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
define("BASE", $base);

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";
$id     = (int)($segments[2] ?? 0);

// whitelist route
$routes = [];
foreach (["artikel", "kategori"] as $m) {
    foreach (["index", "tambah", "ubah", "hapus"] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}
$key = "$module/$page";

// output ditampung dulu supaya modul masih bisa redirect
ob_start();
try {
    if (isset($routes[$key]) && count($segments) <= 3) {
        $db = new Database();
        require $routes[$key];
    } else {
        notFound();
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "<h2>Terjadi kesalahan</h2><p>Pastikan MySQL aktif dan database.sql sudah diimport.</p>";
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
