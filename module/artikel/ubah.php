<?php
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$errors = [];
$values = [];
$artikel = null;

if ($id) {
    try {
        $db = new Database();
        $artikel = $db->getArtikel($id);
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    echo '<a href="' . BASE_URL . '/artikel/index">Kembali</a>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    $errors = validasiArtikel($values);

    if (!$errors) {
        try {
            $ok = $db->updateArtikel(
                $id, $values["judul"], $values["kategori"], $values["status"],
                implode(",", $values["tag"]), $values["isi"]
            );
            if ($ok) {
                $_SESSION["flash"] = "Artikel berhasil diubah.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors["umum"] = "Artikel gagal diubah.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["umum"] = "Terjadi kesalahan saat mengubah data.";
        }
    }
} else {
    // tampilkan data lama
    $values = [
        "judul"    => $artikel["judul"],
        "kategori" => $artikel["kategori"],
        "status"   => $artikel["status"],
        "tag"      => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
        "isi"      => $artikel["isi"],
    ];
}

$form = buatFormArtikel("Update Artikel");
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Ubah Artikel</h2>
<?php if (!empty($errors["umum"])): ?>
    <p class="err"><?= htmlspecialchars($errors["umum"], ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
