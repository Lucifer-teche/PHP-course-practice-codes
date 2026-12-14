<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin") {

    require_once __DIR__ . "/dbh.inc.php";

    if (isset($_POST["delete_user"])) {
        $targetId = $_POST["target_id"];

        if ($targetId == $_SESSION["user_id"]) {
            header("Location: ../admin.php?error=selfdelete");
            exit();
        }

        $query = "DELETE FROM users WHERE id = :id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":id", $targetId);
        $stmt->execute();

        header("Location: ../admin.php?msg=userdeleted");
        exit();
    }

    if (isset($_POST["toggle_role"])) {
        $targetId = $_POST["target_id"];
        $newRole = $_POST["new_role"];

        $query = "UPDATE users SET role = :role WHERE id = :id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":role", $newRole);
        $stmt->bindParam(":id", $targetId);
        $stmt->execute();

        header("Location: ../admin.php?msg=roleupdated");
        exit();
    }

} else {
    header("Location: ../login.php");
    exit();
}