<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "includes/dbh.inc.php";

// Fetch logged-in user profile details
$stmt = $pdo->prepare("SELECT username, email, role FROM users WHERE id = :id;");
$stmt->bindParam(":id", $_SESSION["user_id"]);
$stmt->execute();
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

// Search query for member directory lookup
$searchMember = isset($_GET["member_search"]) ? trim($_GET["member_search"]) : "";
$foundMembers = [];

if (!empty($searchMember)) {
    $searchStmt = $pdo->prepare("SELECT username, email, created_at FROM users WHERE username LIKE :query AND id != :my_id;");
    $term = "%" . $searchMember . "%";
    $searchStmt->bindParam(":query", $term);
    $searchStmt->bindParam(":my_id", $_SESSION["user_id"]);
    $searchStmt->execute();
    $foundMembers = $searchStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile & Settings</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="signup-container" style="max-width: 550px;">
        <div class="signup-card">
            <h2>Welcome, <?php echo htmlspecialchars($currentUser["username"]); ?>!</h2>
            <p class="subtitle">Manage your profile information</p>

            <?php if (isset($_GET["update"]) && $_GET["update"] === "success"): ?>
                <p class="msg success-msg">Profile updated successfully!</p>
            <?php endif; ?>

            <?php if ($_SESSION["user_role"] === "admin"): ?>
                <a href="admin.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none; background:#27ae60; margin-bottom:15px;">Go to Admin Dashboard</a>
            <?php endif; ?>

            <!-- Profile Update Form -->
            <form action="includes/userupdate.inc.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($currentUser["username"]); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($currentUser["email"]); ?>" required>
                </div>

                <div class="form-group">
                    <label for="pwd">New Password (leave blank to keep current)</label>
                    <input type="password" id="pwd" name="pwd" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-primary">Update Profile</button>
            </form>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #eee;">

            <!-- Member Search Section -->
            <h3>Find Other Members</h3>
            <form action="dashboard.php" method="get" style="display: flex; gap: 8px; margin: 10px 0 15px 0;">
                <input type="text" name="member_search" placeholder="Search username..." value="<?php echo htmlspecialchars($searchMember); ?>" style="flex:1; padding: 10px; border:1px solid #ccc; border-radius: 6px;">
                <button type="submit" class="btn-primary" style="width: auto; margin:0;">Search</button>
            </form>

            <?php if (!empty($searchMember)): ?>
                <div style="background: #f8f9fa; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
                    <?php if (empty($foundMembers)): ?>
                        <p style="font-size: 0.85rem; color: #777;">No members found matching "<?php echo htmlspecialchars($searchMember); ?>".</p>
                    <?php else: ?>
                        <?php foreach ($foundMembers as $member): ?>
                            <p style="font-size: 0.9rem; padding: 4px 0;">
                                👤 <strong><?php echo htmlspecialchars($member["username"]); ?></strong> (Joined: <?php echo date("M Y", strtotime($member["created_at"])); ?>)
                            </p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #eee;">

            <!-- Logout & Account Deletion Actions -->
            <div style="display: flex; gap: 10px;">
                <form action="includes/logout.inc.php" method="post" style="flex: 1;">
                    <button type="submit" class="btn-primary" style="background-color: #7f8c8d;">Log Out</button>
                </form>

                <form action="includes/userdelete.inc.php" method="post" style="flex: 1;" onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');">
                    <button type="submit" class="btn-primary" style="background-color: #e74c3c;">Delete Account</button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>