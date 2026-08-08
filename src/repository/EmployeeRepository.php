<?php

class EmployeeRepository
{
    private mysqli $connection;

    public function __construct(Database $database)
    {
        $this->connection = $database->connection();
    }

    /**
     * @return list<array{id: int, name: string, created_at: string}>
     */
    public function all(): array
    {
        $result = $this->connection->query('SELECT id, name, created_at FROM employees ORDER BY id');
        if ($result === false) {
            throw new RuntimeException('クエリの実行に失敗しました。');
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name): void
    {
        $statement = $this->connection->prepare('INSERT INTO employees (name) VALUES (?)');
        if ($statement === false) {
            throw new RuntimeException('ステートメントの準備に失敗しました。');
        }

        $statement->bind_param('s', $name);
        if (!$statement->execute()) {
            throw new RuntimeException('ステートメントの実行に失敗しました。');
        }

        $statement->close();
    }
}
