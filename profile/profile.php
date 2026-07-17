<?php
require_once '../includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Please login to view your profile.";
    $_SESSION['message_type'] = "warning";
    header("Location: {$base_url}/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("
    SELECT u.full_name, u.email, u.phone, u.profile_image, u.created_at, r.role_name 
    FROM users u 
    JOIN roles r ON u.role_id = r.id 
    WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Edge case: User deleted from DB but session active
    header("Location: {$base_url}/auth/logout.php");
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();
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
                <h1 class="h2">My Profile</h1>
                <a href="update-profile.php" class="btn btn-sm btn-primary shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profile
                </a>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 text-center p-4 h-100">
                        <div class="mb-3">
                            <?php if (!empty($user['profile_image'])): ?>
                                <img src="<?php echo $base_url; ?>/assets/uploads/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Image" class="profile-image-preview mx-auto d-block">
                            <?php else: ?>
                                <div class="profile-image-preview mx-auto d-block bg-secondary text-white d-flex align-items-center justify-content-center fs-1">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h4 class="mb-1 fw-bold"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                        <p class="text-muted mb-2">
                            <?php if($user['role_name'] == 'Admin'): ?>
                                <span class="badge bg-danger rounded-pill px-3 py-2"><?php echo htmlspecialchars($user['role_name']); ?></span>
                            <?php else: ?>
                                <span class="badge bg-primary rounded-pill px-3 py-2"><?php echo htmlspecialchars($user['role_name']); ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="text-muted small mb-0"><i class="bi bi-calendar-check me-1"></i> Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Profile Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-sm-4 text-muted fw-bold">Full Name</div>
                                <div class="col-sm-8"><?php echo htmlspecialchars($user['full_name']); ?></div>
                            </div>
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-sm-4 text-muted fw-bold">Email Address</div>
                                <div class="col-sm-8"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-sm-4 text-muted fw-bold">Phone Number</div>
                                <div class="col-sm-8">
                                    <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<span class="text-muted fst-italic">Not provided</span>'; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 text-muted fw-bold">Account Role</div>
                                <div class="col-sm-8"><?php echo htmlspecialchars($user['role_name']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
