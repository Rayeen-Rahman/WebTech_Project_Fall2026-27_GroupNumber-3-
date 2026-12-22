<?php

class Studentdb
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "campus_event_board";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error)
        {
            die("Database connection failed " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn)
        {
            $this->conn->close();
        }
    }

    public function studentExist($StudentID, $Email)
    {
        $sql = "SELECT id FROM students WHERE student_id = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $StudentID, $Email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();

        return $exist;
    }

    public function createStudent($Name, $StudentID, $Email, $Phone, $Department, $Password)
    {
        $HashPassword = password_hash($Password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students
        (name, student_id, email, phone, department, password)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $Name,
            $StudentID,
            $Email,
            $Phone,
            $Department,
            $HashPassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function loginStudent($StudentID, $Password)
    {
        $sql = "SELECT id, name, student_id, password
                FROM students WHERE student_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $StudentID);
        $stmt->execute();

        $result = $stmt->get_result();
        $Student = $result->fetch_assoc();

        $stmt->close();

        if ($Student && password_verify($Password, $Student["password"]))
        {
            return $Student;
        }

        return null;
    }
}

?>
