<?php
// Helper bersama untuk tambah & ubah (bukan route, tidak ada di whitelist)

function artikelKategori()
{
    return ["Berita" => "Berita", "Tutorial" => "Tutorial", "Opini" => "Opini"];
}
function artikelTag()
{
    return ["php" => "PHP", "oop" => "OOP", "mysql" => "MySQL", "web" => "Web"];
}

function buatFormArtikel($submitLabel)
{
    $form = new Form("", $submitLabel);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "select", artikelKategori());
    $form->addField("status", "Status", "radio",
        ["draft" => "Draft", "publish" => "Publish"], ["default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", artikelTag());
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $form;
}

// Ambil input dari POST
function ambilInputArtikel()
{
    $tag = $_POST["tag"] ?? [];
    return [
        "judul"    => trim($_POST["judul"] ?? ""),
        "kategori" => $_POST["kategori"] ?? "",
        "status"   => $_POST["status"] ?? "",
        "tag"      => is_array($tag) ? $tag : [],
        "isi"      => trim($_POST["isi"] ?? ""),
    ];
}

// Validasi server-side, kembalikan array error per field
function validasiArtikel($v)
{
    $err = [];
    if ($v["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($v["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";
    if (!array_key_exists($v["kategori"], artikelKategori())) $err["kategori"] = "Kategori tidak valid.";
    if (!in_array($v["status"], ["draft", "publish"], true)) $err["status"] = "Status wajib dipilih.";
    foreach ($v["tag"] as $t) {
        if (!array_key_exists($t, artikelTag())) { $err["tag"] = "Tag tidak valid."; break; }
    }
    if ($v["isi"] === "") $err["isi"] = "Isi wajib diisi.";
    return $err;
}
