<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $name = "library_db";

    public function connect() {
        $conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
        if ($conn->connect_error) {
            die("Σφάλμα σύνδεσης με τη βάση: " . $conn->connect_error);
        }
        return $conn;
    }
}
