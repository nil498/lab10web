
<?php

$db = new Database();
$pesan = "";

// Menghapus data
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["hapus_id"])) {

    $id = (int) $_POST["hapus_id"];

    if ($db->deleteUser($id)) {
        $pesan = "Data berhasil dihapus.";
    } else {
        $pesan = "Data gagal dihapus.";
    }
}

// Mengambil data user
$data = $db->getAllUsers();

?>

<h2>Data Pengguna</h2>

<?php if ($pesan != ""): ?>
    <p class="pesan">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<a href="/Tugas_Integrasi/user/tambah" class="btn">
    + Tambah User
</a>

<br><br>

<table>

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($data) > 0): ?>

        <?php $no = 1; ?>

        <?php foreach ($data as $user): ?>

        <tr>

            <td><?= $no++ ?></td>

            <td>
                <?= htmlspecialchars($user["nama"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($user["email"]) ?>
            </td>

            <td>

                <a href="/Tugas_Integrasi/user/ubah?id=<?= $user['id'] ?>"
                   class="btn">
                    Ubah
                </a>

                <form method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data?')">

                    <input type="hidden"
                           name="hapus_id"
                           value="<?= $user['id'] ?>">

                    <button type="submit" class="btn">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="4">
                Belum ada data pengguna.
            </td>
        </tr>

    <?php endif; ?>

</table>

<?php $db->close(); ?>
