<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if(isset($_POST['update'])){
    $username = $_POST['username'];
    $email = $_POST['email'];

    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
        $stmt->execute([$username, $email, $password, $_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE id=?");
        $stmt->execute([$username, $email, $_SESSION['user_id']]);
    }

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");
    exit;
}
?>

<h2>Edit Profil</h2>

<form method="POST">
    Username: <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>
    
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
    
    Password Baru (opsional): <input type="password" name="password"><br><br>
    
    <button name="update">Update Profil</button>
</form>

<br>
<a href="dashboard.php">Kembali ke Dashboard</a>