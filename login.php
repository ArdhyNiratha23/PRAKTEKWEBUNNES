<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

$username_valid = "ilkom";
$password_valid = "awawaw";

// cek apakah input kosong
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo "<br>Username atau Password belum diisi";
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

echo "Username: $username<br>";
echo "Password: $password<br>";

if ($username == $username_valid && $password == $password_valid) {

    // simpan data login ke sesi
    $_SESSION["Login"][] = [
        "username" => $username,
        "password" => $password, // masih tersimpan mentah
        "login_at" => date("Y-m-d H:i:s")
    ];

    echo "<br><strong>Login Berhasil</strong><br><br>";

    echo "<strong>Riwayat Login:</strong><br>";
    foreach ($_SESSION["Login"] as $index => $login) {
        echo ($index + 1) . ". " . $login["username"] . " - " . $login["login_at"] . "<br>";
    }

    echo "<br><hr><strong>Detail Array \$_SESSION:</strong><br>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    echo "<br><a href='logout.php'>Logout</a>";

} else {
    echo "<br><strong>Login Gagal</strong>";
    echo "<br><a href='index.html'>Coba Lagi</a>";
}
?>
