<?php

class Auth
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Registrasi pengguna
    public function register($nama, $email, $password)
    {
        $stmt = $this->conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $stmt->close();
            return "Email sudah terdaftar.";
        }

        $stmt->close();

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $stmt->close();
        return "Registrasi gagal.";
    }

    // Login pengguna
    public function login($email, $password)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if (!$user || empty($user["password_hash"])) {
            return false;
        }

        if (!password_verify($password, $user["password_hash"])) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION["user"] = [
            "id" => $user["id"],
            "nama" => $user["nama"],
            "email" => $user["email"],
            "role" => $user["role"]
        ];

        return true;
    }

    // Logout pengguna
    public function logout()
    {
        unset($_SESSION["user"]);
        session_destroy();
    }

    // Memeriksa status login
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data pengguna
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Memastikan pengguna sudah login
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    // Memeriksa hak akses berdasarkan role
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}

?>