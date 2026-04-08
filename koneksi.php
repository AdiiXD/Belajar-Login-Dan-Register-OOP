<?php
class Auth {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "belajar_login");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function register($username, $password) {
        $user = $this->conn->real_escape_string($username);
        $pass = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
        return $this->conn->query($query);
    }

    public function login($username, $password) {
        $user = $this->conn->real_escape_string($username);
        $query = "SELECT * FROM users WHERE username = '$user'";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                return true;
            }
        }
        return false;
    }
}
?>