<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "campus_event_board";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("database connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    //email & username checks, used by RegisControl.php
    public function emailExist($email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM guest WHERE email = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function usernameExist($username)
    {
        $stmt = $this->conn->prepare("SELECT id FROM guest WHERE username = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createStudent($name, $phone, $email, $username, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO guest (name, phone, email, username, password, role) VALUES (?, ?, ?, ?, ?, 'student')"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("sssss", $name, $phone, $email, $username, $hash);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Login
    public function loginUser($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, username, password, role FROM guest WHERE email = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }
}
?>