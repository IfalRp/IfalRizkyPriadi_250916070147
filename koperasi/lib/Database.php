<?php
class Database
{
    private $conn;
    public function __construct($config)
    {
        $this->conn = new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);
        if ($this->conn->connect_error) {
            die('Database connection error: ' . $this->conn->connect_error);
        }
        $this->conn->set_charset('utf8mb4');
    }
    public function conn()
    {
        return $this->conn;
    }
    public function query($sql)
    {
        return $this->conn->query($sql);
    }
    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }
    public function escape($v)
    {
        return $this->conn->real_escape_string($v);
    }
}
