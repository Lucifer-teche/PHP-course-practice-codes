<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="signup-container">
        <div class="signup-card">
            <h2>Welcome Back</h2>
            <p class="subtitle">Please enter your credentials to log in</p>

            <?php if (isset($_GET["error"]) && $_GET["error"] === "wronglogin"): ?>
                <p class="msg error-msg">Incorrect username or password!</p>
            <?php endif; ?>

            <?php if (isset($_GET["msg"]) && $_GET["msg"] === "accountdeleted"): ?>
                <p class="msg success-msg" style="color: #e67e22;">Your account has been permanently deleted.</p>
            <?php endif; ?>

            <form action="includes/loginhandler.inc.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="pwd">Password</label>
                    <input type="password" id="pwd" name="pwd" required>
                </div>

                <button type="submit" class="btn-primary">Log In</button>
            </form>

            <p class="footer-text">Don't have an account? <a href="index.php">Sign up</a></p>
        </div>
    </main>

</body>
</html>