<?php
require_once '../config/config.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$username = $_SESSION['username'];
$firstname = $_SESSION['firstname'];
$lastname = $_SESSION['lastname'];
$is_admin = $_SESSION['is_admin'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .btn-logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-logout:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        }
        .btn-admin {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
        }
        .user-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-users me-2"></i>User Management
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($username); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="logout()">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card welcome-card">
                    <div class="card-body p-5 text-center">
                        <div class="user-info mb-4">
                            <i class="fas fa-user-circle fa-4x mb-3"></i>
                            <h2 class="mb-2">Hello there, <?php echo htmlspecialchars($firstname . ' ' . $lastname); ?>!</h2>
                            <p class="mb-0">Welcome to your dashboard</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <i class="fas fa-user fa-2x text-primary mb-3"></i>
                                        <h5>Username</h5>
                                        <p class="text-muted"><?php echo htmlspecialchars($username); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <i class="fas fa-shield-alt fa-2x text-<?php echo $is_admin ? 'success' : 'info'; ?> mb-3"></i>
                                        <h5>Role</h5>
                                        <p class="text-muted"><?php echo $is_admin ? 'Administrator' : 'User'; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($is_admin): ?>
                        <div class="mt-4">
                            <a href="all_users.php" class="btn btn-admin">
                                <i class="fas fa-users me-2"></i>Manage Users
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <button class="btn btn-logout" onclick="logout()">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function logout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of your account",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Clear session and redirect
                    fetch('../includes/logout.php', {
                        method: 'POST'
                    }).then(() => {
                        window.location.href = 'login.php';
                    }).catch(() => {
                        window.location.href = 'login.php';
                    });
                }
            });
        }
    </script>
</body>
</html>
