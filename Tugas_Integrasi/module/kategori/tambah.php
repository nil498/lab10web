<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: " . BASE_URL . "/kategori/index");
            exit;
        }

        $stmt->close();
        $pesan = "Gagal menyimpan kategori.";
    }
}

?>

<h2>Tambah Kategori</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori"
               value="<?= e($_POST["nama_kategori"] ?? "") ?>" required>
    </p>
    <button type="submit">Simpan</button>
    <a href="<?= e(BASE_URL) ?>/kategori/index">Batal</a>
</form>