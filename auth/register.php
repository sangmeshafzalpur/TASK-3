<?php
require_once '../includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: {$base_url}/index.php");
    exit;
}

$errors = [];
$name = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection could be added here
    
    // Sanitize and validate inputs
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($password)) $errors[] = "Password is required.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
    
    if (empty($errors)) {
        // Check for duplicate email using Prepared Statement
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Email is already registered.";
        }
        $stmt->close();
        
        if (empty($errors)) {
            // Get default 'User' role id
            $role_stmt = $conn->prepare("SELECT id FROM roles WHERE role_name = 'User'");
            $role_stmt->execute();
            $role_result = $role_stmt->get_result();
            $role_row = $role_result->fetch_assoc();
            $role_id = $role_row['id'] ?? 2; // Default to 2 if not found
            $role_stmt->close();
            
            // Hash Password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            // Insert new user using Prepared Statement
            $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, role_id) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssi", $name, $email, $phone, $hashed_password, $role_id);
            
            if ($insert_stmt->execute()) {
                $_SESSION['message'] = "Registration successful! Please login.";
                $_SESSION['message_type'] = "success";
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Something went wrong. Please try again later.";
            }
            $insert_stmt->close();
        }
    }
}
?>

<?php require_once '../includes/navbar.php'; ?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h3 class="font-weight-light my-2">Create Account</h3>
                    </div>
                    <div class="card-body p-5">
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach($errors as $error) echo "<li>{$error}</li>"; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="register.php" method="POST">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputName" type="text" name="name" placeholder="John Doe" value="<?php echo htmlspecialchars($name); ?>" required />
                                <label for="inputName">Full Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" type="email" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email); ?>" required />
                                <label for="inputEmail">Email address</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputPhone" type="text" name="phone" placeholder="1234567890" value="<?php echo htmlspecialchars($phone); ?>" />
                                <label for="inputPhone">Phone Number (Optional)</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Create a password" required />
                                <label for="inputPassword">Password</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input class="form-control" id="inputConfirmPassword" type="password" name="confirm_password" placeholder="Confirm password" required />
                                <label for="inputConfirmPassword">Confirm Password</label>
                            </div>
                            <div class="d-grid gap-2 mt-4 mb-0">
                                <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <div class="small"><a href="login.php">Have an account? Go to login</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
