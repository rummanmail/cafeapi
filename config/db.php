<?php

class Database {

    private $host = "localhost";
    private $db_name = "cafe_api";
    private $username = "root";
    private $password = "root";   // adjust to whatever MAMP expects
    public $conn;

    public function connect(){

        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name,
            8889 // default MAMP MySQL port
        );

        if ($this->conn->connect_error) {
            // output JSON error and stop
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Connection error: ' . $this->conn->connect_error]);
            exit;
        }

        return $this->conn;
    }
}
?>