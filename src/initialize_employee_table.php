<?php

require_once __DIR__ . '/bootstrap.php';

$connection = (new Database())->connection();
$connection->query('DROP TABLE IF EXISTS employees');

$createTableSql = 'CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
)';

$connection->query($createTableSql);
$connection->close();