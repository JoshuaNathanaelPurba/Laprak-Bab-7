<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['delete'])){
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    session_destroy();

    header("Location: register.php"); // atau login.php
    exit;
}
?>

<h2>Hapus Akun</h2>

<p>Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.</p>

<form method="POST">
    <button name="delete" onclick="return confirm('Yakin hapus akun?')">
        Hapus Akun
    </button>
</form>

<br>
<a href="dashboard.php">Batal</a>