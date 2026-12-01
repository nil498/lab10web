
<?php

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $pass = $_POST["pass"] ?? "";
    $tanggal = $_POST["tanggal_lahir"] ?? "";
    $jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    if (trim($nama) == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Nama wajib diisi dan email harus valid.";
        echo '<br><a href="from_input.php">Kembali</a>';
        exit;
    }

} else {
    echo "Tidak ada data yang dikirim.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Form</title>
</head>

<body>

    <h2>Hasil Input Mahasiswa</h2>

    <p>Nama Lengkap: <?= e($nama) ?></p>

    <p>Email: <?= e($email) ?></p>

    <p>Password: <?= str_repeat("*", strlen($pass)) ?></p>

    <p>Tanggal Lahir: <?= e($tanggal) ?></p>

    <p>Jenis Kelamin: <?= e($jenis_kelamin) ?></p>

    <p>Agama: <?= e($agama) ?></p>

    <p>Hobi:
        <?= e(implode(", ", $hobi)) ?>
    </p>

    <p>Alamat: <?= nl2br(e($alamat)) ?></p>

    <br>

    <a href="from_input.php">Kembali ke Form</a>

</body>
</html>
