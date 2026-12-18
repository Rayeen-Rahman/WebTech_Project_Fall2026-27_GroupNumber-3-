<?php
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

function validateRegistrationDate($registrationDate)
{
    if ($registrationDate == "") {
        return "Please select a registration date.";
    }
    $dateObj = DateTime::createFromFormat("Y-m-d", $registrationDate);
    if (!$dateObj || $dateObj->format("Y-m-d") !== $registrationDate) {
        return "Please enter a valid registration date.";
    }
    return "";
}

// Initialize Variables
$eventID = $eventTitle = $registrationDate = "";
$idError = $titleError = $dateError = "";
$registrationResult = "";

// Read Cookie
if (isset($_COOKIE["last_viewed_registration_event"])) {
    $eventID = $_COOKIE["last_viewed_registration_event"];
}

// POST Method
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $eventID = trim($_POST["eventID"] ?? "");
    $eventTitle = trim($_POST["eventTitle"] ?? "");
    $registrationDate = trim($_POST["registrationDate"] ?? "");

    $idError = validateEventID($eventID);
    $titleError = validateEventTitle($eventTitle);
    $dateError = validateRegistrationDate($registrationDate);

    if ($idError == "" && $titleError == "" && $dateError == "") {
        $_SESSION["viewed_event_id"] = $eventID;
        $_SESSION["viewed_event_title"] = $eventTitle;
        $_SESSION["viewed_registration_date"] = $registrationDate;
        setcookie("last_viewed_registration_event", $eventID, time() + 86400, "/");

        $registrationResult = "Validation passed! Ready to view registrations.";
    }
}
?>
