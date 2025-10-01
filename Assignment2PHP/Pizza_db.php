<?php

class Pizza_db {
    private $host = "localhost";
    private $dbname = "Pizza_DB";
    private $username = "root";
    private $password = "12345678";
    private $conn;

    /* Hour 1: Alot of this stuff is just straight from the textbook, I understood it, after bricking myself for a few hours,
    but, I found that it was a lot of the same stuff, so I apologize if it isnt too unique! I'm still a bit shaky,
    the conn is a new PDO that handles the connection logic within the function, establishing and error handling with the
    try catch that gives the error code inside of $e that gets passed into another prebuilt function getMessage,
    that outputs to the person what happened, if I'm understanding it all correctly */
    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>

