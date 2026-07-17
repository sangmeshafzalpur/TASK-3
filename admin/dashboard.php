<?php
require_once '../includes/header.php';

// Check if user is logged in and is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'Admin') {
    $_SESSION['message'] = "Access Denied! You do not have permission to view this page.";
    $_SESSION['message_type'] = "error";
    header("Location: {$base_url}/auth/login.php");
    exit;
}

// Fetch Statistics
// Total Users
$result = $conn->query("SELECT COUNT(id) AS total FROM users");
$totalUsers = $result->fetch_assoc()['total'] ?? 0;

// Active Users
$result = $conn->query("SELECT COUNT(id) AS active FROM users WHERE status = 'Active'");
$activeUsers = $result->fetch_assoc()['active'] ?? 0;

// Admin Users
$result = $conn->query("
    SELECT COUNT(u.id) AS admins 
    FROM users u 
    JOIN roles r ON u.role_id = r.id 
    WHERE r.role_name = 'Admin'
");
$adminUsers = $result->fetch_assoc()['admins'] ?? 0;

// Recently Registered Users (Last 5)
$recentUsersResult = $conn->query("
    SELECT u.full_name, u.email, u.created_at, r.role_name, u.status 
    FROM users u
    JOIN roles r ON u.role_id = r.id
    ORDER BY u.created_at DESC 
    LIMIT 5
");
?>

<?php require_once '../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block bg-light p-0">
            <?php require_once '../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="<?php echo $base_url; ?>/admin/add-user.php" class="btn btn-sm btn-primary">
                        <i class="bi bi-person-plus-fill"></i> Add New User
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-primary h-100 border-0 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="fs-1 me-3"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <h5 class="card-title mb-0">Total Users</h5>
                                <h2 class="mt-2 mb-0"><?php echo $totalUsers; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-success h-100 border-0 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="fs-1 me-3"><i class="bi bi-person-check-fill"></i></div>
                            <div>
                                <h5 class="card-title mb-0">Active Users</h5>
                                <h2 class="mt-2 mb-0"><?php echo $activeUsers; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-info h-100 border-0 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="fs-1 me-3"><i class="bi bi-shield-lock-fill"></i></div>
                            <div>
                                <h5 class="card-title mb-0">Admin Users</h5>
                                <h2 class="mt-2 mb-0"><?php echo $adminUsers; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-secondary h-100 border-0 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="fs-1 me-3"><i class="bi bi-person-x-fill"></i></div>
                            <div>
                                <h5 class="card-title mb-0">Inactive Users</h5>
                                <h2 class="mt-2 mb-0"><?php echo $totalUsers - $activeUsers; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Users Table -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Recently Registered Users</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registered Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($recentUsersResult && $recentUsersResult->num_rows > 0): ?>
                                    <?php while($row = $recentUsersResult->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4 fw-medium"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td>
                                                <?php if($row['role_name'] == 'Admin'): ?>
                                                    <span class="badge bg-danger rounded-pill"><?php echo $row['role_name']; ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary rounded-pill"><?php echo $row['role_name']; ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($row['status'] == 'Active'): ?>
                                                    <span class="text-success"><i class="bi bi-circle-fill small me-1"></i>Active</span>
                                                <?php else: ?>
                                                    <span class="text-muted"><i class="bi bi-circle-fill small me-1"></i>Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M j, Y, g:i a', strtotime($row['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
