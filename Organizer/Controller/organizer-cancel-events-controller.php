<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

function validateEventID($eventID)
{
    if ($eventID == "") {
        return "Event ID is required.";
    }
    if (filter_var($eventID, FILTER_VALIDATE_INT) === false || (int)$eventID < 1) {
        return "Event ID must be a valid positive number.";
    }
    return "";
}

function validateEventTitle($eventTitle)
{
    if ($eventTitle == "") {
        return "Event title is required.";
    }
    if (strlen($eventTitle) < 3) {
        return "Event title must contain at least 3 characters.";
    }
    return "";
}

function validateEventDate($eventDate)
{
    if ($eventDate == "") {
        return "Please select an event date.";
    }
    $dateObj = DateTime::createFromFormat("Y-m-d", $eventDate);
    if (!$dateObj || $dateObj->format("Y-m-d") !== $eventDate) {
        return "Please enter a valid event date.";
    }
    return "";
}

function validateReason($reason)
{
    if ($reason == "") {
        return "Cancellation reason is required.";
    }
    if (strlen($reason) < 10) {
        return "Cancellation reason must contain at least 10 characters.";
    }
    return "";
}

function validateConfirmation($confirmation)
{
    if (!$confirmation) {
        return "Please confirm that you want to cancel this event.";
    }
    return "";
}

// Initialize Variables
$eventID = $eventTitle = $eventDate = $reason = "";
$confirmation = false;
$idError = $titleError = $dateError = $reasonError = $confirmError = "";
$cancelResult = "";

// Read Cookie
if (isset($_COOKIE["last_cancelled_event"])) {
    $eventID = $_COOKIE["last_cancelled_event"];
}

// POST Method
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $eventID = trim($_POST["eventID"] ?? "");
    $eventTitle = trim($_POST["eventTitle"] ?? "");
    $eventDate = trim($_POST["eventDate"] ?? "");
    $reason = trim($_POST["reason"] ?? "");
    $confirmation = isset($_POST["confirmation"]);

    $idError = validateEventID($eventID);
    $titleError = validateEventTitle($eventTitle);
    $dateError = validateEventDate($eventDate);
    $reasonError = validateReason($reason);
    $confirmError = validateConfirmation($confirmation);

    if (
        $idError == "" &&
        $titleError == "" &&
        $dateError == "" &&
        $reasonError == "" &&
        $confirmError == ""
    ) {
        $db = new Database();

        if (!$db->eventExistsById($eventID)) {
            $idError = "Event ID not found.";
        } elseif ($db->cancelEvent($eventID, $eventTitle, $eventDate, $reason)) {
            $_SESSION["cancelled_event_id"] = $eventID;
            $_SESSION["cancelled_event_title"] = $eventTitle;
            $_SESSION["cancelled_event_date"] = $eventDate;
            $_SESSION["cancellation_reason"] = $reason;
            setcookie("last_cancelled_event", $eventID, time() + 86400, "/");

            $cancelResult = "Event cancelled successfully!";
            $eventID = $eventTitle = $eventDate = $reason = "";
            $confirmation = false;
        } else {
            $cancelResult = "Failed to cancel event, please try again.";
        }
    }
}
?>
