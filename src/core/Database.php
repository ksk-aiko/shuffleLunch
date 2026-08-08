<?php

class Database
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = new mysqli('db', 'test_user', 'pass', 'test_database');

        if ($this->connection->connect_errno !== 0) {
            throw new RuntimeException('mysqliの接続に失敗しました。');
        }

        $this->connection->set_charset('utf8mb4');
    }

    public function connection(): mysqli
    {
        return $this->connection;
    }
}
