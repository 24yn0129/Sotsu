<?php
session_start();
require_once "DAO.php";

// ログインチェック
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$dao = new DAO();
$userId = $_SESSION["user_id"];
$workouts = $dao->getWorkoutsByUser($userId);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>筋トレカロリー管理</title>
</head>
<body>
    <h1>筋トレカロリー管理</h1>
    <p>こんにちは、<?= htmlspecialchars($_SESSION["username"]) ?>さん！</p>
    <a href="workout_add.php">記録を追加する</a> | <a href="logout.php">ログアウト</a>

    <h2>記録一覧</h2>
    <?php if (empty($workouts)): ?>
        <p>まだ記録がありません。</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>種目</th>
                <th>体重(kg)</th>
                <th>時間(分)</th>
                <th>消費カロリー(kcal)</th>
                <th>日付</th>
                <th>操作</th>
            </tr>
            <?php foreach ($workouts as $w): ?>
                <tr>
                    <td><?= htmlspecialchars($w["exercise"]) ?></td>
                    <td><?= htmlspecialchars($w["weight"]) ?></td>
                    <td><?= htmlspecialchars($w["time"]) ?></td>
                    <td><?= htmlspecialchars(round($w["calories"])) ?></td>
                    <td><?= htmlspecialchars(date("Y/m/d H:i", strtotime($w["created_at"]))) ?></td>
                    <td>
                        <form action="delete.php" method="post" onsubmit="return confirm('本当に削除しますか？');">
                            <input type="hidden" name="id" value="<?= $w["id"] ?>">
                            <button type="submit">削除</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>