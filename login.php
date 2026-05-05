<?php
session_start();
include 'mysql_DB/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

mysqli_query(
    $conn,
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','user') NOT NULL,
        full_name VARCHAR(100) NOT NULL
    )"
);

$adminHash = password_hash('yash123', PASSWORD_DEFAULT);
$userHash = password_hash('yash123', PASSWORD_DEFAULT);

$insertAdmin = "INSERT INTO users (username, password, role, full_name)
VALUES ('harsh', '$adminHash', 'admin', 'System Admin')
ON DUPLICATE KEY UPDATE
password = VALUES(password),
role = VALUES(role),
full_name = VALUES(full_name)";
mysqli_query($conn, $insertAdmin);

$insertUser = "INSERT INTO users (username, password, role, full_name)
VALUES ('yash', '$userHash', 'user', 'Normal User')
ON DUPLICATE KEY UPDATE
password = VALUES(password),
role = VALUES(role),
full_name = VALUES(full_name)";
mysqli_query($conn, $insertUser);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = "SELECT id, username, password, role, full_name FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['full_name'];

        header('Location: dashboard.php');
        exit();
    }

    $error = 'Invalid username or password.';
}
?>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Login - Hotel Management System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Login</h3>
                        <?php if (!empty($error)) { ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php } ?>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </form>
                        <hr>
                        <small class="text-muted d-block">Admin: <strong>harsh / yash123</strong></small>
                        <small class="text-muted d-block">Normal user: <strong>yash / yash123</strong></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
