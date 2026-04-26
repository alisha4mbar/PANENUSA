<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: index.php?page=login");
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama']);
    $password_baru = $_POST['password'];

    // Sesuai gambar database Anda, kolomnya adalah 'nama_lengkap'
    $target_col = 'nama_lengkap'; 

    if (!empty($password_baru)) {
        // Menggunakan password_hash agar aman
        $password_fix = password_hash($password_baru, PASSWORD_DEFAULT);
        $query = "UPDATE users SET $target_col = '$nama_baru', password = '$password_fix' WHERE id = '$user_id'";
    } else {
        $query = "UPDATE users SET $target_col = '$nama_baru' WHERE id = '$user_id'";
    }

    if (mysqli_query($conn, $query)) {
        // Update session agar nama di dashboard langsung berubah
        $_SESSION['nama'] = $nama_baru;
        echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location.href='dashboard.php?view=home';
              </script>";
    } else {
        echo "Gagal Update: " . mysqli_error($conn);
    }
}
?>