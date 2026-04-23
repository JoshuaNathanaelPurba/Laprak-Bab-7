<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>

<h2>Selamat datang, <?php echo $_SESSION['username']; ?> </h2>

<ul>
    <li><a href="edit.php">Ubah Profil</a></li>
    <li><a href="delete.php">Hapus Akun</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>