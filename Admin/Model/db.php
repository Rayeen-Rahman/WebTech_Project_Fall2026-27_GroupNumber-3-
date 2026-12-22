<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "campus_event_board";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    // Check if an admin already exists with the same ID, username, or email
    public function adminExist($adminId, $username, $email)
    {
        $sql = "SELECT id FROM admins WHERE admin_id = ? OR username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $adminId, $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Save a new admin account with a hashed password
    public function createAdmin($fullName, $adminId, $email, $phone, $gender, $adminRole, $permissions, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (full_name, admin_id, email, phone, gender, admin_role, permissions, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssss", $fullName, $adminId, $email, $phone, $gender, $adminRole, $permissions, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Look up an admin by Admin ID and check their password
    public function loginAdmin($adminId, $password)
    {
        $sql = "SELECT id, full_name, admin_id, username, password FROM admins WHERE admin_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $adminId);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();

        if($admin && password_verify($password, $admin["password"]))
        {
            return $admin;
        }
        return null;
    }
}
?>
