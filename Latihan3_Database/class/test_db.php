
<?php

require_once __DIR__ . "/Database.php";

try {

    $db = new Database();

    echo "<h2>Koneksi database berhasil.</h2>";

    echo "<h3>Data User</h3>";

    $users = $db->getAllUsers();

    if (count($users) > 0) {

        echo "<table border='1' cellpadding='10'>";

        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Nama</th>";
        echo "<th>Email</th>";
        echo "</tr>";

        foreach ($users as $user) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($user["id"]) . "</td>";

            echo "<td>" . htmlspecialchars($user["nama"]) . "</td>";

            echo "<td>" . htmlspecialchars($user["email"]) . "</td>";

            echo "</tr>";
        }

        echo "</table>";

    } else {

        echo "Belum ada data user.";

    }

    $db->close();

} catch (RuntimeException $e) {

    echo $e->getMessage();

}

?>
