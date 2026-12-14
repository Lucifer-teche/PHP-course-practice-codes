<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["user_id"])) {

    $username = trim($_POST["username"]);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $pwd = $_POST["pwd"];
    $userId = $_SESSION["user_id"];

    if (empty($username) || empty($email)) {
        header("Location: ../dashboard.php?error=emptyinput");
        exit();
    }

    try {
        require_once __DIR__ . "/dbh.inc.php";

        // Update with or without new password
        if (!empty($pwd)) {
            $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);
            $query = "UPDATE users SET username = :username, email = :email, pwd = :pwd WHERE id = :id;";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(":pwd", $hashedPwd);
        } else {
            $query = "UPDATE users SET username = :username, email = :email WHERE id = :id;";
            $stmt = $pdo->prepare($query);
        }

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $userId);

        $stmt->execute();

        $_SESSION["user_username"] = $username;

        $pdo = null;
        $stmt = null;

        header("Location: ../dashboard.php?update=success");
        exit();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header("Location: ../login.php");
    exit();
}