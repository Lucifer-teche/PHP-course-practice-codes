<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $pwd = $_POST["pwd"];

    if (empty($username) || empty($pwd)) {
        header("Location: ../login.php?error=emptyinput");
        exit();
    }

    try {
        require_once __DIR__ . "/dbh.inc.php";

        $query = "SELECT * FROM users WHERE username = :username;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pwd, $user["pwd"])) {
            
            session_start();
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_username"] = $user["username"];
            $_SESSION["user_role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: ../admin.php");
            } else {
                header("Location: ../dashboard.php");
            }
            exit();

        } else {
            header("Location: ../login.php?error=wronglogin");
            exit();
        }

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header("Location: ../login.php");
    exit();
}