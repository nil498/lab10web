<?php

$auth = new Auth($conn);
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $email === "" || $password === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        $hasil = $auth->register($nama, $email, $password);

        if ($hasil === true) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        } else {
            $pesan = $hasil;
        }
    }
}

?>

<h2>Registrasi Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Nama</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Daftar</button>
</form>

<p>
    Sudah punya akun?
    <a href="<?= e(BASE_URL) ?>/auth/login">Login</a>
</p>