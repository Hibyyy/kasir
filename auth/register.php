<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="center">
    <div class="card" style="width:400px;">
        <h2 style="margin-bottom:20px;">Register</h2>

        <form action="../proses/proses_register.php" method="POST">
            <div class="form-group">
                <input type="text" name="nama" placeholder="Nama" required>
            </div>

            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="form-group">
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>

            <button type="submit" style="width:100%;">Register</button>
        </form>

        <p style="margin-top:15px; text-align:center;">
            Sudah punya akun? <a href="login.php">Login</a>
        </p>
    </div>
</div>
</body>
</html>
