<?php

$result = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY id DESC");

?>

<h2>Daftar Kategori</h2>

<?php if (Auth::check()): ?>
    <p><a href="<?= e(BASE_URL) ?>/kategori/tambah">+ Tambah Kategori</a></p>
<?php endif; ?>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php $no = 1; ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row["nama_kategori"]) ?></td>
                <?php if (Auth::check()): ?>
                    <td>
                        <a href="<?= e(BASE_URL) ?>/kategori/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>

                        <form method="POST"
                              action="<?= e(BASE_URL) ?>/kategori/hapus"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">Belum ada kategori.</td>
        </tr>
    <?php endif; ?>
</table>