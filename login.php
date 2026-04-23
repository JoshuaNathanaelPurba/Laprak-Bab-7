    <?php
    session_start();
    require 'config.php';

    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if(isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Login</title>
    </head>
    <body>

    <h2>Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        
        Password: <input type="password" name="password" required><br><br>
        
        <button type="submit" name="login">Login</button>
    </form>

    <br>
    <a href="register.php">Belum punya akun? Register</a>

    </body>
    </html>