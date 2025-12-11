<?php
include "../config/koneksi.php";

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = $_POST['role'];

$query = mysqli_query($conn, "INSERT INTO users VALUES (
    '', '$nama', '$username', '$password', '$role'
)");

if ($query) {
    header("Location: ../auth/login.php");
} else {
    echo "Gagal register";
}
?>
