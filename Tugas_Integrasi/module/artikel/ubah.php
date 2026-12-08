<?php

$id = (int) ($_GET["id"] ?? 0);
$pesan = "";

$stmt = $conn->prepare("SELECT id, judul, isi, id_kategori FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$artikel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
    echo '<p><a href="' . e(BASE_URL) . '/artikel/index">Kembali</a></p>';
    return;
}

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
            "UPDATE artikel SET judul = ?, isi = ?, id_kategori = ? WHERE id = ?"
        );
        $stmt->bind_param("ssii", $judul, $isi, $idKategori, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        }

        $stmt->close();
        $pesan = "Gagal memperbarui artikel.";
    }
}

$nilaiJudul = $_POST["judul"] ?? $artikel["judul"];
$nilaiIsi = $_POST["isi"] ?? $artikel["isi"];
$nilaiKategori = (int) ($_POST["id_kategori"] ?? $artikel["id_kategori"] ?? 0);

?>

<h2>Ubah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Judul</label><br>
        <input type="text" name="judul" size="50" value="<?= e($nilaiJudul) ?>" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select name="id_kategori">
            <option value="0">-- Tanpa kategori --</option>
            <?php while ($k = $kategoriList->fetch_assoc()): ?>
                <option value="<?= (int) $k["id"] ?>"
                    <?= $nilaiKategori === (int) $k["id"] ? "selected" : "" ?>>
                    <?= e($k["nama_kategori"]) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <p>
        <label>Isi</label><br>
        <textarea name="isi" rows="8" cols="60" required><?= e($nilaiIsi) ?></textarea>
    </p>

    <button type="submit">Update</button>
    <a href="<?= e(BASE_URL) ?>/artikel/index">Batal</a>
</form>