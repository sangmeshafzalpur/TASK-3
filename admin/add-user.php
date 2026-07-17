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
$name = $email = $phone = $role_id = $status = '';

// Fetch Roles for dropdown
$rolesResult = $conn->query("SELECT id, role_name FROM roles");
$roles = [];
while ($r = $rolesResult->fetch_assoc()) {
    $roles[] = $r;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($password)) $errors[] = "Password is required.";
    if (empty($role_id)) $errors[] = "Role is required.";
    
    if (empty($errors)) {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Email is already registered.";
        }
        $stmt->close();
        
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, role_id, status) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssis", $name, $email, $phone, $hashed_password, $role_id, $status);
            
            if ($insert_stmt->execute()) {
                $_SESSION['message'] = "User added successfully!";
                $_SESSION['message_type'] = "success";
                header("Location: users.php");
                exit;
            } else {
                $errors[] = "Failed to add user.";
            }
            $insert_stmt->close();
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
                <h1 class="h2">Add New User</h1>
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

                    <form action="add-user.php" method="POST">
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
                                <label class="form-label">Temporary Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role_id" class="form-select" required>
                                    <option value="">Select Role</option>
                                    <?php foreach($roles as $role): ?>
                                        <option value="<?php echo $role['id']; ?>" <?php echo ($role_id == $role['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($role['role_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Account Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="Active" <?php echo ($status === 'Active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo ($status === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus"></i> Create User</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
