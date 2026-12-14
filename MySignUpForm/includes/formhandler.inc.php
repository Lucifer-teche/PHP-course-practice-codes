<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $pwd = $_POST["pwd"];
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);

    if (empty($username) || empty($pwd) || empty($email)) {
        header("Location: ../index.php?error=emptyinput");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../index.php?error=invalidemail");
        exit();
    }

    try {
        require_once __DIR__ . "/dbh.inc.php";

        $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, pwd, email) VALUES (:username, :pwd, :email);";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":pwd", $hashedPwd);
        $stmt->bindParam(":email", $email);

        $stmt->execute();

        $userId = $pdo->lastInsertId();

        $pdo = null;
        $stmt = null;

        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"] = $userId;
        $_SESSION["user_username"] = $username;

        header("Location: ../dashboard.php");
        exit();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header("Location: ../index.php");
    exit();
}