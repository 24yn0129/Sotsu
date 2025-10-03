<?php
session_start();
require_once "DAO.php";
require_once "mets.php"; // METsデータを読み込む

// ログインチェック
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$dao = new DAO();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exercise = $_POST["exercise"];
    $weight   = floatval($_POST["weight"]);
    $time     = floatval($_POST["time"]);
    $user_id  = $_SESSION["user_id"];

    // 入力値の検証
    if ($weight > 0 && $time > 0 && isset($exercise_mets[$exercise])) {
        // 消費カロリー計算 (kcal) = METs × 体重(kg) × 時間(h) × 1.05
        $mets = $exercise_mets[$exercise];
        $hours = $time / 60;
        $calories = $mets * $weight * $hours * 1.05;

        $dao->addWorkout($user_id, $exercise, $weight, $time, $calories);

        header("Location: index.php");
        exit;
    } else {
        echo "入力が正しくありません。";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>記録追加</title>
</head>
<body>
    <h1>トレーニング記録追加</h1>
    <form method="post">
        種目:
        <select name="exercise">
            <?php foreach ($exercise_mets as $key => $value): ?>
                <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $key))) ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        体重(kg): <input type="number" step="0.1" name="weight" required>
        <br>
        時間(分): <input type="number" name="time" required>
        <br>
        <button type="submit">保存</button>
    </form>
    <a href="index.php">戻る</a>
</body>
</html>