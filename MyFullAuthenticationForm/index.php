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
    <title>Register Account</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="signup-container">
        <div class="signup-card">
            <h2>Create Account</h2>
            <p class="subtitle">Join us today to get started</p>

            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] === "emptyinput") {
                    echo '<p class="msg error-msg">Please fill in all fields!</p>';
                } elseif ($_GET["error"] === "invalidemail") {
                    echo '<p class="msg error-msg">Invalid email address!</p>';
                } elseif ($_GET["error"] === "usertaken") {
                    echo '<p class="msg error-msg">Username or Email already exists!</p>';
                }
            }
            ?>

            <form action="includes/formhandler.inc.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="johndoe" required>
                </div>

                <div class="form-group">
                    <label for="pwd">Password</label>
                    <input type="password" id="pwd" name="pwd" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="email">E-Mail Address</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required>
                </div>

                <button type="submit" class="btn-primary">Sign Up</button>
            </form>

            <p class="footer-text">Already have an account? <a href="login.php">Log in</a></p>
        </div>
    </main>

</body>
</html>