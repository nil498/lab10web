<?php

$id = (int) ($_GET["id"] ?? 0);
$pesan = "";

$stmt = $conn->prepare("SELECT id, nama_kategori FROM kategori WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$kategori = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kategori) {
    echo "<h2>Kategori tidak ditemukan.</h2>";
    echo '<p><a href="' . e(BASE_URL) . '/kategori/index">Kembali</a></p>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        $stmt = $conn->prepare("UPDATE kategori SET nama_kategori = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: " . BASE_URL . "/kategori/index");
            exit;
        }

        $stmt->close();
        $pesan = "Gagal memperbarui kategori.";
    }
}

?>

<h2>Ubah Kategori</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori"
               value="<?= e($_POST["nama_kategori"] ?? $kategori["nama_kategori"]) ?>" required>
    </p>
    <button type="submit">Update</button>
    <a href="<?= e(BASE_URL) ?>/kategori/index">Batal</a>
</form>