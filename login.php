<?php
session_start();
require_once "DAO.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dao = new DAO();
    $username = $_POST["username"];
    $password = $_POST["password"];

    $user = $dao->getUser($username);
    
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit;
    } else {
        $message = "ユーザー名またはパスワードが違います。";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
</head>
<body>
    <h1>ログイン</h1>
    <?php if ($message): ?>
        <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        ユーザー名: <input type="text" name="username" required><br>
        パスワード: <input type="password" name="password" required><br>
        <button type="submit">ログイン</button>
    </form>
    <a href="register.php">新規ユーザー登録はこちら</a>
</body>
</html>