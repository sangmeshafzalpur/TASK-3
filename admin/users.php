<?php
require_once '../includes/header.php';

// Check if user is logged in and is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_name'] !== 'Admin') {
    $_SESSION['message'] = "Access Denied!";
    $_SESSION['message_type'] = "error";
    header("Location: {$base_url}/auth/login.php");
    exit;
}

// Pagination setup
$limit = 5; // Number of entries to show in a page.
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search and Sorting setup
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'created_at';
$order = isset($_GET['order']) && strtolower($_GET['order']) === 'asc' ? 'ASC' : 'DESC';

// Whitelist allowed sort columns to prevent SQL injection
$allowed_sorts = ['full_name', 'email', 'role_name', 'status', 'created_at'];
if (!in_array($sort_by, $allowed_sorts)) {
    $sort_by = 'created_at';
}

// Build query conditions
$whereClause = "";
$params = [];
$types = "";

if ($search !== '') {
    $whereClause = "WHERE u.full_name LIKE ? OR u.email LIKE ?";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

// Get total records for pagination
$countQuery = "SELECT COUNT(u.id) AS total FROM users u $whereClause";
$stmtCount = $conn->prepare($countQuery);
if ($search !== '') {
    $stmtCount->bind_param($types, ...$params);
}
$stmtCount->execute();
$totalResult = $stmtCount->get_result();
$totalRecords = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $limit);
$stmtCount->close();

// Fetch users
$query = "
    SELECT u.id, u.full_name, u.email, u.phone, u.status, u.created_at, r.role_name 
    FROM users u 
    JOIN roles r ON u.role_id = r.id 
    $whereClause 
    ORDER BY " . ($sort_by === 'role_name' ? 'r.role_name' : "u.{$sort_by}") . " $order 
    LIMIT ?, ?
";

// Add limit and start to params for binding
$params[] = $start;
$params[] = $limit;
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Toggle Order for column links
$next_order = $order === 'ASC' ? 'DESC' : 'ASC';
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
                <h1 class="h2">Manage Users</h1>
                <div class="btn-toolbar mb-2 mb-md-0 gap-2">
                    <!-- Export Button placeholder for Future Enhancement (Step 10) -->
                    <a href="add-user.php" class="btn btn-sm btn-primary shadow-sm">
                        <i class="bi bi-person-plus-fill me-1"></i> Add User
                    </a>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    
                    <!-- Search Form -->
                    <form method="GET" action="users.php" class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search name or email..." value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
                                <?php if($search): ?>
                                    <a href="users.php" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Clear</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <a href="?search=<?php echo urlencode($search); ?>&sort_by=full_name&order=<?php echo $next_order; ?>" class="text-decoration-none text-dark">
                                            Name <?php if($sort_by == 'full_name') echo $order == 'ASC' ? '<i class="bi bi-arrow-up-short"></i>' : '<i class="bi bi-arrow-down-short"></i>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="?search=<?php echo urlencode($search); ?>&sort_by=email&order=<?php echo $next_order; ?>" class="text-decoration-none text-dark">
                                            Email <?php if($sort_by == 'email') echo $order == 'ASC' ? '<i class="bi bi-arrow-up-short"></i>' : '<i class="bi bi-arrow-down-short"></i>'; ?>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="?search=<?php echo urlencode($search); ?>&sort_by=role_name&order=<?php echo $next_order; ?>" class="text-decoration-none text-dark">
                                            Role <?php if($sort_by == 'role_name') echo $order == 'ASC' ? '<i class="bi bi-arrow-up-short"></i>' : '<i class="bi bi-arrow-down-short"></i>'; ?>
                                        </a>
                                    </th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($result->num_rows > 0): ?>
                                    <?php while($user = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td class="fw-medium">
                                                <?php echo htmlspecialchars($user['full_name']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <?php if($user['role_name'] == 'Admin'): ?>
                                                    <span class="badge bg-danger rounded-pill"><?php echo htmlspecialchars($user['role_name']); ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary rounded-pill"><?php echo htmlspecialchars($user['role_name']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($user['status'] == 'Active'): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-muted small">
                                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <?php if($user['id'] !== $_SESSION['user_id']): ?>
                                                    <a href="delete-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger delete-btn" title="Delete">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                    <?php else: ?>
                                                    <button class="btn btn-sm btn-outline-secondary" title="Cannot delete yourself" disabled>
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            No users found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if($totalPages > 1): ?>
                    <nav aria-label="User pagination" class="mt-4">
                        <ul class="pagination justify-content-center mb-0">
                            
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&sort_by=<?php echo $sort_by; ?>&order=<?php echo $order; ?>">Previous</a>
                            </li>

                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort_by=<?php echo $sort_by; ?>&order=<?php echo $order; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&sort_by=<?php echo $sort_by; ?>&order=<?php echo $order; ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>

                </div>
            </div>
        </main>
    </div>
</div>

<?php 
$stmt->close();
require_once '../includes/footer.php'; 
?>
