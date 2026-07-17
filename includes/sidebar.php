<?php
// Ensure this file is included after session_start()
$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['role_name'] ?? '';
?>
<div class="sidebar p-3 d-flex flex-column h-100 shadow-sm">
    <h5 class="text-uppercase text-muted fw-bold mb-4 px-2" style="font-size: 0.8rem; letter-spacing: 1px;">
        <i class="bi bi-grid-fill me-2"></i> Menu
    </h5>
    
    <ul class="nav flex-column mb-auto">
        <?php if ($userRole === 'Admin'): ?>
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/admin/dashboard.php" class="nav-link py-3 <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/admin/users.php" class="nav-link py-3 <?php echo ($currentPage == 'users.php' || $currentPage == 'add-user.php' || $currentPage == 'edit-user.php') ? 'active' : ''; ?>">
                    <i class="bi bi-people-fill"></i> Manage Users
                </a>
            </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/profile/profile.php" class="nav-link py-3 <?php echo ($currentPage == 'profile.php' || $currentPage == 'update-profile.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-badge-fill"></i> My Profile
            </a>
        </li>
    </ul>

    <hr class="text-secondary border-secondary">
    
    <div class="mt-auto px-2 pb-2">
        <a href="<?php echo $base_url; ?>/auth/logout.php" class="btn btn-outline-danger w-100 text-start">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </a>
    </div>
</div>
