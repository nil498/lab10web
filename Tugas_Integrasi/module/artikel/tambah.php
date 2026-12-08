<?php

$pesan = "";
$kategoriList = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    $idKategori = (int) ($_POST["id_kategori"] ?? 0);
    $idKategori = $idKategori > 0 ? $idKategori : null;

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO artikel (judul, isi, id_kategori) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $judul, $isi, $idKategori);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        }

        $stmt->close();
        $pesan = "Gagal menyimpan artikel.";
    }
}

?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Judul</label><br>
        <input type="text" name="judul" size="50"
               value="<?= e($_POST["judul"] ?? "") ?>" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select name="id_kategori">
            <option value="0">-- Tanpa kategori --</option>
            <?php while ($k = $kategoriList->fetch_assoc()): ?>
                <option value="<?= (int) $k["id"] ?>"
                    <?= ((int) ($_POST["id_kategori"] ?? 0) === (int) $k["id"]) ? "selected" : "" ?>>
                    <?= e($k["nama_kategori"]) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <p>
        <label>Isi</label><br>
        <textarea name="isi" rows="8" cols="60" required><?= e($_POST["isi"] ?? "") ?></textarea>
    </p>

    <button type="submit">Simpan</button>
    <a href="<?= e(BASE_URL) ?>/artikel/index">Batal</a>
</form>