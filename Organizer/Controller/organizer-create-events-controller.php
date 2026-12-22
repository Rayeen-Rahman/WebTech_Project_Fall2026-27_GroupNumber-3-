<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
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
    if ($eventDate < date("Y-m-d")) {
        return "Event date cannot be in the past.";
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
        return "Please select an event category.";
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

// Initialize Variables
$eventTitle = $eventDate = $eventTime = $venue = $category = $seats = $description = "";

$titleError = $dateError = $timeError = $venueError = $categoryError = $seatsError = $descriptionError = "";
$eventResult = "";
$Remember = false;


// Check if remember cookie is set
if (isset($_COOKIE["remember_event"])) {
    $eventTitle = $_COOKIE["remember_event"];
    $Remember = true;
}

// AJAX Check Event Title
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkEventTitle"])) {
    $eventTitle = trim($_POST["eventTitle"] ?? "");
    $titleErr = validateEventTitle($eventTitle);
    if ($titleErr !== "") {
        echo $titleErr;
        exit();
    }
    $db = new Database();
    if ($db->eventTitleExist($eventTitle)) {
        echo "Event title already exists";
    } else {
        echo "Event title available";
    }
    exit();
}

// POST Method
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $eventTitle = trim($_POST["eventTitle"] ?? "");
    $eventDate = trim($_POST["eventDate"] ?? "");
    $eventTime = trim($_POST["eventTime"] ?? "");
    $venue = trim($_POST["venue"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $seats = trim($_POST["seats"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $Remember = isset($_POST["remember"]);

    $titleError = validateEventTitle($eventTitle);
    $dateError = validateEventDate($eventDate);
    $timeError = validateEventTime($eventTime);
    $venueError = validateVenue($venue);
    $categoryError = validateCategory($category);
    $seatsError = validateSeats($seats);
    $descriptionError = validateDescription($description);

    if (
        $titleError == "" &&
        $dateError == "" &&
        $timeError == "" &&
        $venueError == "" &&
        $categoryError == "" &&
        $seatsError == "" &&
        $descriptionError == ""
    )

    {
        $db = new Database();
        if ($db->eventTitleExist($eventTitle)) {
            $titleError = "Event title already exists.";
        } else if ($db->eventExist($eventTitle, $eventDate, $venue)) {
            $titleError = "This event already exists at the same date and venue.";
        } else if ($db->createEvent($eventTitle, $eventDate, $eventTime, $venue, $category, $seats, $description)) {
            $_SESSION["event_created"] = true;
            $_SESSION["event_title"] = $eventTitle;
            $eventResult = "Event created successfully!";

            if ($Remember) {
                setcookie("remember_event", $eventTitle, time() + 86400, "/");
            } else {
                setcookie("remember_event", "", time() - 86400, "/");
            }

            header("Location: organizer-manage-my-events.php");
            exit();
        } else {
            $eventResult = "Event creation failed, try again.";
        }
}
}
?>
