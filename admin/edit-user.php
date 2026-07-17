<?php
require_once '../includes/header.php';

// Check Admin Access
if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'Admin') {
    $_SESSION['message'] = "Access Denied!";
    $_SESSION['message_type'] = "error";
    header("Location: {$base_url}/auth/login.php");
    exit;
}

$errors = [];
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id <= 0) {
    header("Location: users.php");
    exit;
}

// Fetch Roles
$rolesResult = $conn->query("SELECT id, role_name FROM roles");
$roles = [];
while ($r = $rolesResult->fetch_assoc()) {
    $roles[] = $r;
}

// Fetch Existing User Data
$stmt = $conn->prepare("SELECT full_name, email, phone, role_id, status FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $_SESSION['message'] = "User not found!";
    $_SESSION['message_type'] = "error";
    header("Location: users.php");
    exit;
}
$user = $result->fetch_assoc();
$stmt->close();

$name = $user['full_name'];
$email = $user['email'];
$phone = $user['phone'];
$role_id = $user['role_id'];
$status = $user['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $role_id = (int)$_POST['role_id'];
    $status = $_POST['status'] ?? 'Active';
    $password = $_POST['password'] ?? ''; // Optional for update

    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    
    // Admin cannot change their own role or status to lock themselves out easily
    if ($user_id === $_SESSION['user_id'] && ($role_id !== $user['role_id'] || $status !== 'Active')) {
        $errors[] = "You cannot change your own role or set yourself to Inactive.";
    }

    if (empty($errors)) {
        // Check email duplication (exclude current user)
        $email_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $email_stmt->bind_param("si", $email, $user_id);
        $email_stmt->execute();
        $email_stmt->store_result();
        
        if ($email_stmt->num_rows > 0) {
            $errors[] = "Email is already in use by another account.";
        }
        $email_stmt->close();

        if (empty($errors)) {
            if (!empty($password)) {
                // Update with password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $update_stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, role_id=?, status=?, password=? WHERE id=?");
                $update_stmt->bind_param("ssssssi", $name, $email, $phone, $role_id, $status, $hashed_password, $user_id);
            } else {
                // Update without password
                $update_stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, role_id=?, status=? WHERE id=?");
                $update_stmt->bind_param("sssssi", $name, $email, $phone, $role_id, $status, $user_id);
            }

            if ($update_stmt->execute()) {
                $_SESSION['message'] = "User updated successfully!";
                $_SESSION['message_type'] = "success";
                
                // If admin updated their own info, update session (except password)
                if ($user_id === $_SESSION['user_id']) {
                    $_SESSION['full_name'] = $name;
                }
                
                header("Location: users.php");
                exit;
            } else {
                $errors[] = "Failed to update user.";
            }
            $update_stmt->close();
        }
    }
}
?>

<?php require_once '../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 d-md-block bg-light p-0">
            <?php require_once '../includes/sidebar.php'; ?>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                <h1 class="h2">Edit User</h1>
                <a href="users.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Users
                </a>
            </div>

            <div class="card shadow-sm border-0 col-lg-8">
                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach($errors as $error) echo "<li>{$error}</li>"; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="edit-user.php?id=<?php echo $user_id; ?>" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role_id" class="form-select" required <?php echo ($user_id === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                    <?php foreach($roles as $role): ?>
                                        <option value="<?php echo $role['id']; ?>" <?php echo ($role_id == $role['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($role['role_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if($user_id === $_SESSION['user_id']): ?>
                                    <!-- Hidden input to retain role value if select is disabled -->
                                    <input type="hidden" name="role_id" value="<?php echo $role_id; ?>">
                                    <small class="text-muted">You cannot change your own role.</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Account Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required <?php echo ($user_id === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                    <option value="Active" <?php echo ($status === 'Active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo ($status === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                                <?php if($user_id === $_SESSION['user_id']): ?>
                                    <input type="hidden" name="status" value="<?php echo $status; ?>">
                                <?php endif; ?>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
