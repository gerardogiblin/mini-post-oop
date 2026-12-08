<?php

declare(strict_types=1);

namespace App\Config;

use mysqli;

class Database {
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "product";

    private mysqli $conn; 

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
    }

    public function getConnection(): mysqli {
        return $this->conn;
    }
}

?>