<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hotel Management System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-3">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
                        <p class="text-muted mb-4">
                            You are logged in as <strong><?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?></strong>.
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="index.php" class="btn btn-primary mr-2 mb-2">Open Hotel Dashboard</a>
                            <?php if ($isAdmin) { ?>
                                <a href="index.php#create-user" class="btn btn-success mr-2 mb-2">Create New User</a>
                            <?php } ?>
                            <a href="logout.php" class="btn btn-outline-secondary mb-2">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
