<?php
session_start();

// Strict Admin Authorization Guard
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: dashboard.php");
    exit();
}

require_once "includes/dbh.inc.php";

// 1. Capture search input if submitted
$searchQuery = isset($_GET["search"]) ? trim($_GET["search"]) : "";

// 2. Execute SQL query based on search input
if (!empty($searchQuery)) {
    // Search by username OR email using LIKE wildcard search
    $stmt = $pdo->prepare("SELECT id, username, email, role, created_at FROM users WHERE username LIKE :search OR email LIKE :search ORDER BY id ASC;");
    $searchTerm = "%" . $searchQuery . "%";
    $stmt->bindParam(":search", $searchTerm);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Fetch all user records if search field is empty
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY id ASC;");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="admin-container">
        <div class="signup-card admin-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Admin Control Panel</h2>
                <div>
                    <a href="dashboard.php" style="margin-right: 15px; color: #4a90e2; font-weight: 600; text-decoration: none;">My Profile</a>
                    <a href="includes/logout.inc.php" style="color: #e74c3c; font-weight: 600; text-decoration: none;">Logout</a>
                </div>
            </div>

            <!-- Search Form -->
            <form action="admin.php" method="get" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" placeholder="Search by username or email..." value="<?php echo htmlspecialchars($searchQuery); ?>" style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                <button type="submit" class="btn-primary" style="width: auto; margin-top: 0;">Search</button>
                <?php if (!empty($searchQuery)): ?>
                    <a href="admin.php" class="btn-primary" style="width: auto; margin-top: 0; background: #7f8c8d; text-decoration: none; display: inline-flex; align-items: center; padding: 0 15px;">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (isset($_GET["msg"])): ?>
                <p class="msg success-msg">Action performed successfully!</p>
            <?php endif; ?>

            <?php if (isset($_GET["error"]) && $_GET["error"] === "selfdelete"): ?>
                <p class="msg error-msg">You cannot delete your own active admin account!</p>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #888;">No users found matching "<?php echo htmlspecialchars($searchQuery); ?>".</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user["id"]); ?></td>
                                <td><?php echo htmlspecialchars($user["username"]); ?></td>
                                <td><?php echo htmlspecialchars($user["email"]); ?></td>
                                <td>
                                    <span class="badge <?php echo $user["role"] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                        <?php echo htmlspecialchars($user["role"]); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user["created_at"]); ?></td>
                                <td class="action-cell">
                                    <form action="includes/adminaction.inc.php" method="post" style="display:inline;">
                                        <input type="hidden" name="target_id" value="<?php echo $user["id"]; ?>">
                                        <input type="hidden" name="new_role" value="<?php echo $user["role"] === 'admin' ? 'user' : 'admin'; ?>">
                                        <button type="submit" name="toggle_role" class="btn-sm btn-role">
                                            Make <?php echo $user["role"] === 'admin' ? 'User' : 'Admin'; ?>
                                        </button>
                                    </form>

                                    <form action="includes/adminaction.inc.php" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="target_id" value="<?php echo $user["id"]; ?>">
                                        <button type="submit" name="delete_user" class="btn-sm btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>