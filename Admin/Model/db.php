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

    // Check if an event with the same title already exists
    public function eventTitleExist($eventTitle)
    {
        $sql = "SELECT id FROM admin_events WHERE event_title = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $eventTitle);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Save a new event linked to the logged-in admin via foreign key
    public function createEvent($adminIdStr, $eventTitle, $eventDate, $eventTime, $venue, $category, $availableSeats, $description)
    {
        $sqlAdmin = "SELECT id FROM admins WHERE admin_id = ?";
        $stmtAdmin = $this->conn->prepare($sqlAdmin);
        $stmtAdmin->bind_param("s", $adminIdStr);
        $stmtAdmin->execute();
        $result = $stmtAdmin->get_result();
        $adminRow = $result->fetch_assoc();
        $stmtAdmin->close();

        if(!$adminRow)
        {
            return false;
        }

        $adminDbId = (int)$adminRow["id"];
        $sql = "INSERT INTO admin_events (admin_id, event_title, event_date, event_time, venue, category, available_seats, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssssis", $adminDbId, $eventTitle, $eventDate, $eventTime, $venue, $category, $availableSeats, $description);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Check if a user already exists with the same User ID, username, or email
    public function userExist($userId, $username, $email)
    {
        $sql = "SELECT id FROM users WHERE user_id = ? OR username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $userId, $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Save a new user linked to the logged-in admin via foreign key
    public function createUser($adminIdStr, $fullName, $userId, $email, $phone, $userType, $username, $password)
    {
        $sqlAdmin = "SELECT id FROM admins WHERE admin_id = ?";
        $stmtAdmin = $this->conn->prepare($sqlAdmin);
        $stmtAdmin->bind_param("s", $adminIdStr);
        $stmtAdmin->execute();
        $result = $stmtAdmin->get_result();
        $adminRow = $result->fetch_assoc();
        $stmtAdmin->close();

        if(!$adminRow)
        {
            return false;
        }

        $adminDbId = (int)$adminRow["id"];
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (added_by, full_name, user_id, email, phone, user_type, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssssss", $adminDbId, $fullName, $userId, $email, $phone, $userType, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Check if a notice with the same title already exists
    public function noticeTitleExist($noticeTitle)
    {
        $sql = "SELECT id FROM notices WHERE notice_title = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $noticeTitle);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Save a new notice linked to the logged-in admin via foreign key
    public function createNotice($adminIdStr, $noticeTitle, $targetAudience, $priority, $publishDate, $expiryDate, $noticeMessage)
    {
        $sqlAdmin = "SELECT id FROM admins WHERE admin_id = ?";
        $stmtAdmin = $this->conn->prepare($sqlAdmin);
        $stmtAdmin->bind_param("s", $adminIdStr);
        $stmtAdmin->execute();
        $result = $stmtAdmin->get_result();
        $adminRow = $result->fetch_assoc();
        $stmtAdmin->close();

        if(!$adminRow)
        {
            return false;
        }

        $adminDbId = (int)$adminRow["id"];
        $sql = "INSERT INTO notices (admin_id, notice_title, target_audience, priority, publish_date, expiry_date, notice_message) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssss", $adminDbId, $noticeTitle, $targetAudience, $priority, $publishDate, $expiryDate, $noticeMessage);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Check if an event code has already been reviewed
    public function reviewExist($eventCode)
    {
        $sql = "SELECT id FROM event_reviews WHERE event_code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $eventCode);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Check if an organizer exists by email
    public function organizerEmailExist($organizerEmail)
    {
        $sql = "SELECT id FROM organizers WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $organizerEmail);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Save an event review linked to both admins(id) and organizers(id) via foreign keys
    public function createEventReview($adminIdStr, $organizerEmail, $eventCode, $eventTitle, $decision, $reason)
    {
        $sqlAdmin = "SELECT id FROM admins WHERE admin_id = ?";
        $stmtAdmin = $this->conn->prepare($sqlAdmin);
        $stmtAdmin->bind_param("s", $adminIdStr);
        $stmtAdmin->execute();
        $adminRow = $stmtAdmin->get_result()->fetch_assoc();
        $stmtAdmin->close();

        $sqlOrg = "SELECT id FROM organizers WHERE email = ?";
        $stmtOrg = $this->conn->prepare($sqlOrg);
        $stmtOrg->bind_param("s", $organizerEmail);
        $stmtOrg->execute();
        $orgRow = $stmtOrg->get_result()->fetch_assoc();
        $stmtOrg->close();

        if(!$adminRow || !$orgRow)
        {
            return false;
        }

        $adminDbId = (int)$adminRow["id"];
        $organizerDbId = (int)$orgRow["id"];
        $sql = "INSERT INTO event_reviews (admin_id, organizer_id, event_code, event_title, decision, reason) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissss", $adminDbId, $organizerDbId, $eventCode, $eventTitle, $decision, $reason);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Fetch reviewed events along with organizer email and club name via foreign key JOIN
    public function getEventReviews()
    {
        $sql = "SELECT er.event_code, er.event_title, o.email AS organizer_email, o.club_name, er.decision, er.reason
                FROM event_reviews er
                JOIN organizers o ON er.organizer_id = o.id
                ORDER BY er.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $reviews = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $reviews;
    }
}
?>
