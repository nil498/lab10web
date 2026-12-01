
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama wajib diisi dan email harus valid.";

    } else {

        try {

            $db = new Database();

            if ($db->insertUser($nama, $email)) {
                $pesan = "Data berhasil disimpan.";
            } else {
                $pesan = "Data gagal disimpan.";
            }

            $db->close();

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";

        }
    }
}

$form = new Form("", "Simpan Pengguna");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email", "email");

?>

<h2>Tambah Pengguna</h2>

<?php if ($pesan != ""): ?>
    <p class="pesan">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php $form->displayForm($_POST); ?>

<br><br>

<a href="/Tugas_Integrasi/user/index" class="btn">
    Kembali
</a>
