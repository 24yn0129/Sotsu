<?php
require_once "config.php";

class DAO {
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(DSN, DB_USER, DB_PASSWORD);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("DB接続エラー: " . $e->getMessage());
        }
    }

    // ユーザー登録
    public function registerUser($username, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$username, $hash]);
    }

    // ユーザー名からユーザー情報を取得
    public function getUser($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    // 新しいトレーニング記録を追加
    public function addWorkout($userId, $exercise, $weight, $time, $calories) {
        $sql = "INSERT INTO workouts (user_id, exercise, weight, time, calories, created_at) 
                 VALUES (?, ?, ?, ?, ?, GETDATE())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId, $exercise, $weight, $time, $calories]);
    }

    // 指定した記録を削除
    public function deleteWorkout($workoutId, $userId) {
        $sql = "DELETE FROM workouts WHERE id = ? AND user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$workoutId, $userId]);
    }

    // 特定のユーザーの全記録を取得
    public function getWorkoutsByUser($userId) {
        $sql = "SELECT * FROM workouts WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}