    <?php
    require 'config.php';

    if(isset($_POST['register'])){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);

        header("Location: login.php");
        exit;
    }
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Register</title>
    </head>
    <body>

    <h2>Register</h2>

    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        
        Email: <input type="email" name="email" required><br><br>
        
        Password: <input type="password" name="password" required><br><br>
        
        <button type="submit" name="register">Daftar</button>
    </form>

    <br>
    <a href="login.php">Sudah punya akun? Login</a>

    </body>
    </html>