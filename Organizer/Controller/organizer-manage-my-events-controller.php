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

function validateEventTime($eventTime)
{
    if ($eventTime == "") {
        return "Please select an event time.";
    }
    if (!preg_match("/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/", $eventTime)) {
        return "Please enter a valid event time.";
    }
    return "";
}

function validateVenue($venue)
{
    if ($venue == "") {
        return "Venue is required.";
    }
    return "";
}

function validateCategory($category)
{
    if ($category == "") {
        return "Please select a category.";
    }
    $validCategories = array("Workshop", "Seminar", "Competition", "Cultural", "Sports", "Other");
    if (!in_array($category, $validCategories)) {
        return "Select a valid event category.";
    }
    return "";
}

function validateSeats($seats)
{
    if ($seats == "") {
        return "Available seats are required.";
    }
    if (filter_var($seats, FILTER_VALIDATE_INT) === false || (int)$seats < 1 || (int)$seats > 1000) {
        return "Seats must be a whole number between 1 and 1000.";
    }
    return "";
}

function validateDescription($description)
{
    if ($description == "") {
        return "Event description is required.";
    }
    if (strlen($description) < 10) {
        return "Description must contain at least 10 characters.";
    }
    return "";
}

function validateAction($action)
{
    if ($action == "") {
        return "Please select an action.";
    }
    $validActions = array("Edit", "Delete");
    if (!in_array($action, $validActions)) {
        return "Please select a valid action.";
    }
    return "";
}

// Initialize Variables
$eventID = $eventTitle = $eventDate = $eventTime = $venue = $category = $seats = $description = $action = "";
$idError = $titleError = $dateError = $timeError = $venueError = $categoryError = $seatsError = $descriptionError = $actionError = "";
$manageResult = "";

// Read Cookie
if (isset($_COOKIE["last_managed_event"])) {
    $eventID = $_COOKIE["last_managed_event"];
}

// AJAX Check Event ID
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkEvent"])) {
    $eventID = trim($_POST["eventID"] ?? "");
    $idErr = validateEventID($eventID);
    if ($idErr !== "") {
        echo $idErr;
        exit();
    }
    $db = new Database();
    if ($db->eventExistsById($eventID)) {
        echo "Event ID found";
    } else {
        echo "Event ID not found";
    }
    exit();
}

// POST Method
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $eventID = trim($_POST["eventID"] ?? "");
    $eventTitle = trim($_POST["eventTitle"] ?? "");
    $eventDate = trim($_POST["eventDate"] ?? "");
    $eventTime = trim($_POST["eventTime"] ?? "");
    $venue = trim($_POST["venue"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $seats = trim($_POST["seats"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $action = trim($_POST["action"] ?? "");

    $idError = validateEventID($eventID);
    $actionError = validateAction($action);

    if ($action !== "Delete") {
        $titleError = validateEventTitle($eventTitle);
        $dateError = validateEventDate($eventDate);
        $timeError = validateEventTime($eventTime);
        $venueError = validateVenue($venue);
        $categoryError = validateCategory($category);
        $seatsError = validateSeats($seats);
        $descriptionError = validateDescription($description);
    }

    if (
        $idError == "" &&
        $titleError == "" &&
        $dateError == "" &&
        $timeError == "" &&
        $venueError == "" &&
        $categoryError == "" &&
        $seatsError == "" &&
        $descriptionError == "" &&
        $actionError == ""
    ) {
        $db = new Database();

        if (!$db->eventExistsById($eventID)) {
            $idError = "Event ID not found.";
        } elseif ($action === "Edit") {
            if ($db->updateEvent($eventID, $eventTitle, $eventDate, $eventTime, $venue, $category, $seats, $description)) {
                $_SESSION["managed_event_id"] = $eventID;
                $_SESSION["managed_action"] = $action;
                setcookie("last_managed_event", $eventID, time() + 86400, "/");
                $manageResult = "Event updated successfully!";
            } else {
                $manageResult = "Failed to update event, please try again.";
            }
        } elseif ($action === "Delete") {
            if ($db->deleteEvent($eventID)) {
                $_SESSION["managed_event_id"] = $eventID;
                $_SESSION["managed_action"] = $action;
                setcookie("last_managed_event", "", time() - 86400, "/");
                $manageResult = "Event deleted successfully!";
                $eventID = $eventTitle = $eventDate = $eventTime = $venue = $category = $seats = $description = $action = "";
            } else {
                $manageResult = "Failed to delete event, please try again.";
            }
        }
    }
}
?>
