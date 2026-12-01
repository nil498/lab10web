
<?php

$db = new Database();

$id = (int) ($_GET["id"] ?? 0);

$user = $db->getUserById($id);

$pesan = "";

if (!$user) {

    echo "<h2>Data pengguna tidak ditemukan.</h2>";

} else {

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $pesan = "Nama wajib diisi dan email harus valid.";

        } else {

            if ($db->updateUser($id, $nama, $email)) {

                $pesan = "Data berhasil diperbarui.";

                $user = $db->getUserById($id);

            } else {

                $pesan = "Data gagal diperbarui.";

            }
        }
    }

    $form = new Form("", "Update Data");

    $form->addField("nama", "Nama Lengkap");
    $form->addField("email", "Email", "email");

    ?>

    <h2>Ubah Data Pengguna</h2>

    <?php if ($pesan != ""): ?>
        <p class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <?php
    $form->displayForm([
        "nama" => $_POST["nama"] ?? $user["nama"],
        "email" => $_POST["email"] ?? $user["email"]
    ]);
    ?>

    <?php
}

$db->close();

?>

<br>

<a href="/Tugas_Integrasi/user/index" class="btn">
    Kembali
</a>
