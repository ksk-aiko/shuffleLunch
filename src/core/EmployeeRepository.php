<?php

class EmployeeRepository
{
    private $mysqli;

    public function __construct()
    {
        // データベースに接続
        $this->mysqli = new mysqli('db', 'test_user', 'pass', 'test_database');
        // 接続エラーの確認
        if ($this->mysqli->connect_error) {
            throw new RuntimeException('mysqliの接続に失敗しました。', $this->mysqli->connect_error);
        }
    }

    public function findAll(): array
    {
        $result = $this->mysqli->query('SELECT * FROM employees');
        if (!$result) {
            throw new RuntimeException('クエリの実行に失敗しました。', $this->mysqli->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name): void
    {
        $stmt = $this->mysqli->prepare('INSERT INTO employees (name) VALUES (?)');
        if (!$stmt) {
            throw new RuntimeException('ステートメントの準備に失敗しました。', $this->mysqli->error);
        }
        $stmt->bind_param('s', $name);
        if (!$stmt->execute()) {
            throw new RuntimeException('ステートメントの実行に失敗しました。', $stmt->error);
        }
        $stmt->close();
    }
}
