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
$errors = [];

// Fetch current user data
$stmt = $conn->prepare("SELECT full_name, email, phone, profile_image FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: {$base_url}/auth/logout.php");
    exit;
}
$user = $result->fetch_assoc();
$stmt->close();

$name = $user['full_name'];
$email = $user['email'];
$phone = $user['phone'];
$current_image = $user['profile_image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $password = $_POST['password'] ?? '';
    
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    
    // Check email duplicate
    if (empty($errors)) {
        $email_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $email_stmt->bind_param("si", $email, $user_id);
        $email_stmt->execute();
        $email_stmt->store_result();
        
        if ($email_stmt->num_rows > 0) {
            $errors[] = "Email is already in use.";
        }
        $email_stmt->close();
    }

    // Handle Image Upload
    $new_image = $current_image;
    if (empty($errors) && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['profile_image']['tmp_name'];
        $file_name = $_FILES['profile_image']['name'];
        $file_size = $_FILES['profile_image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png'];
        $max_size = 2 * 1024 * 1024; // 2 MB
        
        if (!in_array($file_ext, $allowed_exts)) {
            $errors[] = "Only JPG, JPEG, and PNG files are allowed.";
        } elseif ($file_size > $max_size) {
            $errors[] = "File size must be under 2MB.";
        } else {
            // Generate unique filename
            $new_image = uniqid('profile_', true) . '.' . $file_ext;
            $upload_path = "../assets/uploads/" . $new_image;
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                // Delete old image if it exists and isn't a default
                if (!empty($current_image) && file_exists("../assets/uploads/" . $current_image)) {
                    unlink("../assets/uploads/" . $current_image);
                }
            } else {
                $errors[] = "Failed to upload image.";
                $new_image = $current_image; // Revert on failure
            }
        }
    }

    if (empty($errors)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $update_stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, profile_image=?, password=? WHERE id=?");
            $update_stmt->bind_param("sssssi", $name, $email, $phone, $new_image, $hashed_password, $user_id);
        } else {
            $update_stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, profile_image=? WHERE id=?");
            $update_stmt->bind_param("ssssi", $name, $email, $phone, $new_image, $user_id);
        }

        if ($update_stmt->execute()) {
            $_SESSION['full_name'] = $name; // Update session name
            $_SESSION['message'] = "Profile updated successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: profile.php");
            exit;
        } else {
            $errors[] = "Failed to update profile.";
        }
        $update_stmt->close();
    }
}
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
                <h1 class="h2">Update Profile</h1>
                <a href="profile.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Profile
                </a>
            </div>

            <div class="card shadow-sm border-0 col-lg-8 mb-5">
                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach($errors as $error) echo "<li>{$error}</li>"; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Note: enctype="multipart/form-data" is required for file uploads -->
                    <form action="update-profile.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="row mb-4">
                            <div class="col-md-4 text-center mb-3 mb-md-0">
                                <?php if (!empty($current_image)): ?>
                                    <img src="<?php echo $base_url; ?>/assets/uploads/<?php echo htmlspecialchars($current_image); ?>" id="image_preview" alt="Preview" class="profile-image-preview mx-auto d-block mb-3">
                                <?php else: ?>
                                    <img src="data:image/svg+xml;charset=UTF8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22150%22%20height%3D%22150%22%20viewBox%3D%220%200%20150%20150%22%3E%3Crect%20width%3D%22150%22%20height%3D%22150%22%20fill%3D%22%23e9ecef%22%2F%3E%3Cpath%20d%3D%22M75%2035a20%2020%200%20100%2040%2020%2020%200%20000-40zm-35%2075c0-15.5%2020-25%2035-25s35%209.5%2035%2025H40z%22%20fill%3D%22%23adb5bd%22%2F%3E%3C%2Fsvg%3E" id="image_preview" alt="Preview" class="profile-image-preview mx-auto d-block mb-3">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8 d-flex flex-column justify-content-center">
                                <label for="profile_image" class="form-label fw-bold">Upload New Profile Picture</label>
                                <input class="form-control" type="file" id="profile_image" name="profile_image" accept=".jpg, .jpeg, .png">
                                <div class="form-text mt-2">Allowed formats: JPG, JPEG, PNG. Max size: 2MB.</div>
                            </div>
                        </div>

                        <hr class="mb-4 text-muted">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label class="form-label fw-bold">Change Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Update Profile</button>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
