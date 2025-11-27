<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$akunValid = [
    'admin' => 'admin123',
    'siswa1' => 'pass123',
];

if (isset($akunValid[$username]) && $akunValid[$username] === $password) {
    header("Location: dashboard.html");
    exit();
} else {
    echo "<script>alert('Login gagal: Username atau password salah.'); window.location.href='index.html';</script>";
    exit();
}
?>
