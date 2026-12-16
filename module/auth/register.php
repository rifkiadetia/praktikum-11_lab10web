<?php
$errors = [];
$values = [];
$pesan  = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";
    $values = ["nama" => $nama, "email" => $email];

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email tidak valid.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    }
    if ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    }

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan  = "Registrasi berhasil. Silakan login.";
                    $sukses = true;
                    $values = [];
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form("", "Daftar");
$form->addField("nama", "Nama", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
if ($values) $form->setValues($values);
$form->setErrors($errors);
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan): ?>
<p class="<?= $sukses ? "ok" : "err" ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>
