<?php

$auth = new Auth($conn);
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $pesan = "Email dan password wajib diisi.";
    } else {
        if ($auth->login($email, $password)) {
            session_regenerate_id(true);

            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password salah.";
        }
    }
}

?>

<h2>Login Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <p><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Login</button>
</form>

<p>
    Belum punya akun?
    <a href="<?= e(BASE_URL) ?>/auth/register">Daftar di sini</a>
</p>