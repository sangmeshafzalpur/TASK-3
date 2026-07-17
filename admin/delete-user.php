<?php
require_once '../includes/header.php';

// Check if user is logged in and is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'Admin') {
    $_SESSION['message'] = "Access Denied!";
    $_SESSION['message_type'] = "error";
    header("Location: {$base_url}/auth/login.php");
    exit;
}

// Get user ID to delete
$id_to_delete = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Prevent Admin from deleting themselves
if ($id_to_delete === $_SESSION['user_id']) {
    $_SESSION['message'] = "You cannot delete your own account!";
    $_SESSION['message_type'] = "error";
    header("Location: users.php");
    exit;
}

if ($id_to_delete > 0) {
    // First, fetch the user to get their profile image so we can delete the file from the server
    $img_stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
    $img_stmt->bind_param("i", $id_to_delete);
    $img_stmt->execute();
    $img_result = $img_stmt->get_result();
    
    if ($img_row = $img_result->fetch_assoc()) {
        $profile_image = $img_row['profile_image'];
        
        // Delete user record
        $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $del_stmt->bind_param("i", $id_to_delete);
        
        if ($del_stmt->execute()) {
            // Check if they have a profile image and if it exists on disk, then delete it
            if (!empty($profile_image) && file_exists("../assets/uploads/" . $profile_image)) {
                unlink("../assets/uploads/" . $profile_image);
            }
            $_SESSION['message'] = "User deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to delete user.";
            $_SESSION['message_type'] = "error";
        }
        $del_stmt->close();
    } else {
        $_SESSION['message'] = "User not found.";
        $_SESSION['message_type'] = "error";
    }
    $img_stmt->close();
} else {
    $_SESSION['message'] = "Invalid Request!";
    $_SESSION['message_type'] = "error";
}

// Redirect back to users page
header("Location: users.php");
exit;
?>
