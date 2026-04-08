<?php
include 'koneksi.php';
$auth = new Auth(); // Instansiasi objek

if (isset($_POST['register'])) {
    if ($auth->register($_POST['username'], $_POST['password'])) {
        echo "<script>alert('Registrasi OOP berhasil!'); window.location='login.php';</script>";
    } else {
        echo "Gagal mendaftar. Username mungkin sudah dipakai.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register (OOP)</title></head>
<body>
    <h2>Daftar Akun Baru (Versi OOP)</h2>
    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>
</body>
</html>