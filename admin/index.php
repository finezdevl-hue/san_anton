<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// If already logged in, redirect to dashboard
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | San Antón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1A0F0A;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #e0d0c1;
        }
        .login-card {
            background: rgba(26, 15, 10, 0.9);
            border: 1px solid rgba(212, 160, 23, 0.3);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .btn-gold {
            background-color: #D4A017;
            color: #1A0F0A;
            font-weight: bold;
        }
        .btn-gold:hover {
            background-color: #F5C542;
            color: #1A0F0A;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 style="color: #D4A017;">San Antón</h2>
        <p>Admin Login</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required value="admin">
            <div class="form-text text-muted">Use 'admin'</div>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required value="admin123">
            <div class="form-text text-muted">Use 'admin123'</div>
        </div>
        <button type="submit" class="btn btn-gold w-100">Login</button>
    </form>
</div>

</body>
</html>
