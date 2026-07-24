<?php
require_once 'config.php';

$error = '';

if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT admin_id, password FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['username'] = $username;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMS Water Billing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href=".logo.png" type="image/png" sizes="16x16">

</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5 ">
                <div class="card py-5 shadow border">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="text-primary">Water Billing System</h4>
                            <p class="text-muted" style="font-size: 14px;">Admin Login</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger" style="font-size: 14px;"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 14px;">Username</label>
                                <input type="text" placeholder="Enter your username" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 14px;">Password</label>
                                <input type="password" placeholder="Enter your password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
                        </form>
                        
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>