<?php
require_once __DIR__ . "/_form.php";

$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    $errors = validasiArtikel($values);

    if (!$errors) {
        try {
            $db = new Database();
            $ok = $db->insertArtikel(
                $values["judul"], $values["kategori"], $values["status"],
                implode(",", $values["tag"]), $values["isi"]
            );
            if ($ok) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors["umum"] = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["umum"] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = buatFormArtikel("Simpan Artikel");
if ($values) $form->setValues($values);   // data input tidak hilang saat error
$form->setErrors($errors);
?>
<h2>Tambah Artikel</h2>
<?php if (!empty($errors["umum"])): ?>
    <p class="err"><?= htmlspecialchars($errors["umum"], ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
