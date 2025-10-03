<?php
session_start();
require_once "DAO.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dao = new DAO();
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($dao->getUser($username)) {
        $message = "そのユーザー名はすでに使用されています。";
    } else {
        $dao->registerUser($username, $password);
        $message = "ユーザー登録が完了しました！ログインしてください。";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ユーザー登録</title>
</head>
<body>
    <h1>ユーザー登録</h1>
    <?php if ($message): ?>
        <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        ユーザー名: <input type="text" name="username" required><br>
        パスワード: <input type="password" name="password" required><br>
        <button type="submit">登録</button>
    </form>
    <a href="login.php">ログインはこちら</a>
</body>
</html>