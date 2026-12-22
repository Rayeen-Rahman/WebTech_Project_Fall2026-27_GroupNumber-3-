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
        if($this->conn->connect_error)
        {
            die("Database connection failed: " . $this->conn->connect_error);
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

    public function organizerExist($OrganizerID, $Email)
    {
        $sql = "SELECT id FROM organizers WHERE organizer_id = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $OrganizerID, $Email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function phoneExist($Phone)
    {
        $sql = "SELECT id FROM organizers WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $Phone);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createOrganizer($ClubName, $OrganizerID, $Department, $ContactName, $Email, $Phone, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO organizers (club_name, organizer_id, department, contact_name, email, phone, password) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssss", $ClubName, $OrganizerID, $Department, $ContactName, $Email, $Phone, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginOrganizer($OrganizerID, $Email, $Password)
    {
        $sql = "SELECT id, club_name, organizer_id, department, contact_name, email, password FROM organizers WHERE organizer_id = ? AND email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $OrganizerID, $Email);
        $stmt->execute();
        $result = $stmt->get_result();
        $organizer = $result->fetch_assoc();
        $stmt->close();

        if($organizer && password_verify($Password, $organizer["password"]))
        {
            return $organizer;
        }
        return null;
    }



    public function eventExist($eventTitle, $eventDate, $venue)
    {
        $sql = "SELECT id FROM events WHERE event_title = ? AND event_date = ? AND venue = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $eventTitle, $eventDate, $venue);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function eventTitleExist($eventTitle)
    {
        $sql = "SELECT id FROM events WHERE event_title = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $eventTitle);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

     public function createEvent($eventTitle, $eventDate, $eventTime, $venue, $category, $seats, $description)
    {
        $sql = "INSERT INTO events (event_title, event_date, event_time, venue, category, seats, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $seatsInt = (int)$seats;
        $stmt->bind_param("sssssis", $eventTitle, $eventDate, $eventTime, $venue, $category, $seatsInt, $description);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function eventExistsById($eventID)
    {
        $sql = "SELECT id FROM events WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $idInt = (int)$eventID;
        $stmt->bind_param("i", $idInt);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function updateEvent($eventID, $eventTitle, $eventDate, $eventTime, $venue, $category, $seats, $description)
    {
        $sql = "UPDATE events SET event_title = ?, event_date = ?, event_time = ?, venue = ?, category = ?, seats = ?, description = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $seatsInt = (int)$seats;
        $idInt = (int)$eventID;
        $stmt->bind_param("sssssisi", $eventTitle, $eventDate, $eventTime, $venue, $category, $seatsInt, $description, $idInt);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteEvent($eventID)
    {
        $sql = "DELETE FROM events WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $idInt = (int)$eventID;
        $stmt->bind_param("i", $idInt);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getEventRegistrations($eventID, $registrationDate)
    {
        $sql = "SELECT id, student_name, student_email, registration_date FROM registrations WHERE event_id = ? AND registration_date = ?";
        try {
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                return null;
            }
            $idInt = (int)$eventID;
            $stmt->bind_param("is", $idInt, $registrationDate);
            $stmt->execute();
            $result = $stmt->get_result();
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $stmt->close();
            return $rows;
        } catch (mysqli_sql_exception $e) {
            return null;
        }
    }

    public function cancelEvent($eventID, $eventTitle, $eventDate, $reason)
    {
        try {
            $logSql = "INSERT INTO cancelled_events (event_id, event_title, event_date, reason) VALUES (?, ?, ?, ?)";
            $logStmt = $this->conn->prepare($logSql);
            if ($logStmt) {
                $idInt = (int)$eventID;
                $logStmt->bind_param("isss", $idInt, $eventTitle, $eventDate, $reason);
                $logStmt->execute();
                $logStmt->close();
            }
        } catch (mysqli_sql_exception $e) {
            // cancelled_events table is optional; proceed with deleting from events
        }

        return $this->deleteEvent($eventID);
    }
}
?>
