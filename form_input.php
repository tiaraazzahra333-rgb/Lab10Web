<?php
// Integrasi class Form + Database (tambah, tampil, hapus user)
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/functions.php';
session_start();
define("BASE", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

$pesan = "";
$nama = input("nama");
$email = input("email");
$users = [];
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus"])) {
            cekHapus();
            $pesan = $db->deleteUser((int)input("hapus")) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } elseif ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Nama wajib diisi dan email harus valid.";
        } else {
            $db->insertUser($nama, $email);
            $pesan = "Data berhasil disimpan.";
            $nama = $email = "";
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = $ex->getCode() === 1062 ? "Email sudah terdaftar." : "Terjadi kesalahan pada database.";
}
$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "value" => $nama]);
$form->addField("email", "Email", "email", [], ["required" => true, "value" => $email]);

include __DIR__ . "/template/header.php";
?>
<h2>Form Input User (OOP)</h2>
<?php if ($pesan): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
<h3>Data User</h3>
<table>
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($users as $u): ?>
<tr><td><?= $u["id"] ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td>
<td><form method="post" onsubmit="return confirm('Yakin hapus?')"><input type="hidden" name="token" value="<?= token() ?>"><button class="hapus" name="hapus" value="<?= $u["id"] ?>">Hapus</button></form></td></tr>
<?php endforeach; ?>
</table>
<?php include __DIR__ . "/template/footer.php";
