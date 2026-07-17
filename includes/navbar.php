<?php
// Ensure this file is included after session_start()
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role_name'] ?? '';
$userName = $_SESSION['full_name'] ?? 'Guest';
?>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-primary" href="<?php echo $base_url; ?>/index.php">
            <i class="bi bi-shield-lock-fill"></i> UserManagement
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left side navigation -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>/index.php">Home</a>
                </li>
                <?php if ($isLoggedIn && $userRole === 'Admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>/admin/dashboard.php">Dashboard</a>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- Right side navigation -->
            <div class="d-flex align-items-center gap-3">
                <!-- Dark Mode Toggle Button -->
                <button id="theme-toggle" class="btn btn-outline-secondary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" title="Toggle Theme">
                    <i class="bi bi-moon-fill"></i>
                </button>

                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle rounded-pill px-4" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($userName); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li><a class="dropdown-item" href="<?php echo $base_url; ?>/profile/profile.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                            <?php if ($userRole === 'Admin'): ?>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>/admin/users.php"><i class="bi bi-people me-2"></i>Manage Users</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo $base_url; ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/auth/login.php" class="btn btn-outline-primary px-4">Login</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="btn btn-primary px-4">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
