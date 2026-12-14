<?php
session_start();

// Block access if user is NOT logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="signup-container">
        <div class="signup-card">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_username"]); ?>! 👋</h2>
            <p class="subtitle">You are logged into your private area.</p>

            <div style="margin: 20px 0; padding: 15px; background: #eef5fc; border-radius: 8px;">
                <p><strong>Status:</strong> Active Session</p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION["user_username"]); ?></p>
            </div>

            <form action="includes/logout.inc.php" method="post">
                <button type="submit" class="btn-primary" style="background-color: #e74c3c;">Log Out</button>
            </form>
        </div>
    </main>

</body>
</html>