<?php
session_start();
require_once "DAO.php";

// ログインチェック
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $dao = new DAO();
    $workoutId = $_POST["id"];
    $userId = $_SESSION["user_id"];

    $dao->deleteWorkout($workoutId, $userId);
}

header("Location: index.php");
exit;