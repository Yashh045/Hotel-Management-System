<?php
session_start();
include 'mysql_DB/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($fullName === '' || $username === '' || $password === '' || !in_array($role, ['admin', 'user'], true)) {
        $error = 'Please fill all fields correctly.';
    } else {
        $fullNameEsc = mysqli_real_escape_string($conn, $fullName);
        $usernameEsc = mysqli_real_escape_string($conn, $username);
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insertUser = "INSERT INTO users (username, password, role, full_name)
                       VALUES ('$usernameEsc', '$passwordHash', '$role', '$fullNameEsc')";

        if (mysqli_query($conn, $insertUser)) {
            $success = 'User account created successfully.';
        } else {
            $error = 'Username already exists or invalid data.';
        }
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - Hotel Management System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="mb-4">Create User Account</h3>

                        <?php if ($error !== '') { ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php } ?>

                        <?php if ($success !== '') { ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php } ?>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required>
                            </div>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="user">Normal User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Create User</button>
                        </form>

                        <hr>
                        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
