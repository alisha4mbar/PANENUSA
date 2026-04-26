<?php
session_start();
include 'config.php';
$action = $_GET['action'] ?? '';

if ($action == 'register') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $hp = $_POST['hp'];
    $role = (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users")) == 0) ? 'Admin' : 'User';

    $sql = "INSERT INTO users (nama_lengkap, email, password, nomor_hp, role) VALUES ('$nama', '$email', '$password', '$hp', '$role')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php?page=login';</script>";
    }
} 

if ($action == 'login') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Email/Password Salah!'); window.location='index.php?page=login';</script>";
    }
}
?>