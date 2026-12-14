<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["user_id"])) {

    $userId = $_SESSION["user_id"];

    try {
        require_once __DIR__ . "/dbh.inc.php";

        $query = "DELETE FROM users WHERE id = :id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":id", $userId);
        $stmt->execute();

        $pdo = null;
        $stmt = null;

        session_unset();
        session_destroy();

        header("Location: ../login.php?msg=accountdeleted");
        exit();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header("Location: ../login.php");
    exit();
}