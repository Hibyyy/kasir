<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="center">
    <div class="card" style="width:360px;">
        <h2 style="margin-bottom:20px;">Login</h2>

        <form action="../proses/proses_login.php" method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" style="width:100%;">Login</button>
        </form>

        <p style="margin-top:15px; text-align:center;">
            Belum punya akun? <a href="register.php">Register</a>
        </p>
    </div>
</div>
</body>
</html>
