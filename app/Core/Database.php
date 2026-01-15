<?php

namespace App\Core;

use mysqli;

class Database
{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        // Create database if not exists
        $this->conn->query("CREATE DATABASE IF NOT EXISTS " . $this->dbname);
        $this->conn->select_db($this->dbname);
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function escape($string)
    {
        return $this->conn->real_escape_string($string);
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    public function error()
    {
        return $this->conn->error;
    }
}
