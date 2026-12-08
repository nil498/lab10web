<?php

$sql = "SELECT a.id, a.judul, a.isi, a.created_at, k.nama_kategori
        FROM artikel a
        LEFT JOIN kategori k ON a.id_kategori = k.id
        ORDER BY a.id DESC";

$result = $conn->query($sql);

?>

<h2>Daftar Artikel</h2>

<?php if (Auth::check()): ?>
    <p><a href="<?= e(BASE_URL) ?>/artikel/tambah">+ Tambah Artikel</a></p>
<?php endif; ?>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Isi</th>
        <th>Tanggal</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php $no = 1; ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row["judul"]) ?></td>
                <td><?= e($row["nama_kategori"] ?? "-") ?></td>
                <td><?= e(mb_strimwidth($row["isi"], 0, 100, "...")) ?></td>
                <td><?= e($row["created_at"]) ?></td>
                <?php if (Auth::check()): ?>
                    <td>
                        <a href="<?= e(BASE_URL) ?>/artikel/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>

                        <form method="POST"
                              action="<?= e(BASE_URL) ?>/artikel/hapus"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">Belum ada artikel.</td>
        </tr>
    <?php endif; ?>
</table>