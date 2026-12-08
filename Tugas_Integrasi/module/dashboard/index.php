
<?php

$user = Auth::user();

?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <strong><?= e($user["nama"] ?? "Pengguna") ?></strong>!
</p>

<p>
    Kamu berhasil login ke sistem.
</p>

<p>
    Email: <?= e($user["email"] ?? "") ?>
</p>

<p>
    Role: <?= e($user["role"] ?? "") ?>
</p>

<hr>

<h3>Menu</h3>

<ul>
    <li>
        <a href="<?= e(BASE_URL) ?>/artikel/index">
            Daftar Artikel
        </a>
    </li>

    <li>
        <a href="<?= e(BASE_URL) ?>/artikel/tambah">
            Tambah Artikel
        </a>
    </li>

    <li>
        <a href="<?= e(BASE_URL) ?>/kategori/index">
            Daftar Kategori
        </a>
    </li>

    <li>
        <a href="<?= e(BASE_URL) ?>/auth/logout">
            Logout
        </a>
    </li>
</ul>