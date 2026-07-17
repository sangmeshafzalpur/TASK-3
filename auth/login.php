<?php
require_once '../includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: {$base_url}/index.php");
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $password = $_POST['password'] ?? '';
    
    if (empty($email)) $errors[] = "Email is required.";
    if (empty($password)) $errors[] = "Password is required.";
    
    if (empty($errors)) {
        // Fetch user from DB using Prepared Statement
        $stmt = $conn->prepare("
            SELECT u.id, u.full_name, u.password, u.status, r.role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.email = ?
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if ($user['status'] === 'Inactive') {
                $errors[] = "Your account is inactive. Please contact administrator.";
            } else {
                // Verify password
                if (password_verify($password, $user['password'])) {
                    
                    // Session Fixation Prevention
                    session_regenerate_id(true);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role_name'] = $user['role_name'];
                    
                    $_SESSION['message'] = "Welcome back, " . htmlspecialchars($user['full_name']) . "!";
                    $_SESSION['message_type'] = "success";
                    
                    // Redirect based on role
                    if ($user['role_name'] === 'Admin') {
                        header("Location: {$base_url}/admin/dashboard.php");
                    } else {
                        header("Location: {$base_url}/profile/profile.php");
                    }
                    exit;
                } else {
                    $errors[] = "Invalid email or password.";
                }
            }
        } else {
            $errors[] = "Invalid email or password.";
        }
        $stmt->close();
    }
}
?>

<?php require_once '../includes/navbar.php'; ?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h3 class="font-weight-light my-2">Login</h3>
                    </div>
                    <div class="card-body p-5">
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach($errors as $error) echo "<li>{$error}</li>"; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" type="email" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email); ?>" required />
                                <label for="inputEmail">Email address</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Password" required />
                                <label for="inputPassword">Password</label>
                            </div>
                            <div class="d-grid gap-2 mt-4 mb-0">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <div class="small"><a href="register.php">Need an account? Sign up!</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
