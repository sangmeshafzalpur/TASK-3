<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="auth-wrapper" style="min-height: calc(100vh - 56px);">
    <div class="container py-5">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-lg-8">
                <div class="mb-4">
                    <i class="bi bi-shield-lock-fill text-primary" style="font-size: 5rem;"></i>
                </div>
                <h1 class="display-4 fw-bold mb-4 text-gradient">Secure User Management System</h1>
                <p class="lead mb-5 text-muted">
                    A professional, production-ready full-stack web application built with PHP 8, MySQLi, and Bootstrap 5. Featuring Role-Based Access Control, secure authentication, and profile management.
                </p>
                
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role_name'] === 'Admin'): ?>
                            <a href="admin/dashboard.php" class="btn btn-primary btn-lg px-4 shadow-sm">
                                <i class="bi bi-speedometer2 me-2"></i> Go to Dashboard
                            </a>
                        <?php else: ?>
                            <a href="profile/profile.php" class="btn btn-primary btn-lg px-4 shadow-sm">
                                <i class="bi bi-person-circle me-2"></i> Go to Profile
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="auth/login.php" class="btn btn-primary btn-lg px-5 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login
                        </a>
                        <a href="auth/register.php" class="btn btn-outline-secondary btn-lg px-5 shadow-sm bg-white">
                            <i class="bi bi-person-plus-fill me-2"></i> Register
                        </a>
                    <?php endif; ?>
                </div>

                <div class="row mt-5 pt-5 text-start g-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white bg-opacity-75" style="backdrop-filter: blur(10px);">
                            <div class="card-body">
                                <h3 class="h5 text-primary mb-3"><i class="bi bi-lock-fill me-2"></i> Security First</h3>
                                <p class="card-text text-muted small">Built with prepared statements to prevent SQL Injection, password hashing via BCRYPT, and secure session management.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white bg-opacity-75" style="backdrop-filter: blur(10px);">
                            <div class="card-body">
                                <h3 class="h5 text-primary mb-3"><i class="bi bi-person-badge me-2"></i> Role-Based</h3>
                                <p class="card-text text-muted small">Strict Role-Based Access Control (RBAC) ensuring Admins can manage everything while Users are restricted to their own profiles.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white bg-opacity-75" style="backdrop-filter: blur(10px);">
                            <div class="card-body">
                                <h3 class="h5 text-primary mb-3"><i class="bi bi-palette-fill me-2"></i> Modern UI/UX</h3>
                                <p class="card-text text-muted small">Fully responsive design using Bootstrap 5, featuring dark mode toggle, smooth animations, and SweetAlert2 notifications.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Gradient text specific for landing page */
    .text-gradient {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<?php require_once 'includes/footer.php'; ?>
