<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
{
    header("Location: Login.php");
    exit();
}

$LoggedInAdmin = $_SESSION["username"] ?? ($_SESSION["admin_id"] ?? "Admin");

function validateEventTitle($EventTitle)
{
    if($EventTitle == "")
    {
        return "Event Title is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9 .,'-]{3,100}$/", $EventTitle))
    {
        return "Event Title must be 3-100 characters (letters, numbers, spaces, basic punctuation)";
    }
    return "";
}

function validateEventDate($EventDate)
{
    if($EventDate == "")
    {
        return "Event Date is Required";
    }
    $dateObj = DateTime::createFromFormat("Y-m-d", $EventDate);
    if(!$dateObj || $dateObj->format("Y-m-d") !== $EventDate)
    {
        return "Enter a valid date";
    }
    if($EventDate < date("Y-m-d"))
    {
        return "Event date cannot be in the past";
    }
    return "";
}

function validateEventTime($EventTime)
{
    if($EventTime == "")
    {
        return "Event Time is Required";
    }
    if(!preg_match("/^([01]\d|2[0-3]):[0-5]\d$/", $EventTime))
    {
        return "Enter a valid time (HH:MM)";
    }
    return "";
}

function validateVenue($Venue)
{
    if($Venue == "")
    {
        return "Venue is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9 .,#-]{3,100}$/", $Venue))
    {
        return "Venue must be 3-100 characters without special symbols";
    }
    return "";
}

function validateCategory($Category)
{
    if($Category == "")
    {
        return "Category is Required";
    }
    $allowedCategories = ["Workshop", "Seminar", "Competition", "Cultural", "Sports", "Other"];
    if(!in_array($Category, $allowedCategories))
    {
        return "Please select a valid category";
    }
    return "";
}

function validateAvailableSeats($AvailableSeats)
{
    if($AvailableSeats == "")
    {
        return "Available Seats is Required";
    }
    $seats = filter_var($AvailableSeats, FILTER_VALIDATE_INT);
    if($seats === false || $seats < 1 || $seats > 5000)
    {
        return "Available seats must be a whole number between 1 and 5000";
    }
    return "";
}

function validateDescription($Description)
{
    if($Description == "")
    {
        return "Description is Required";
    }
    if(strlen($Description) < 10 || strlen($Description) > 500)
    {
        return "Description must be between 10 and 500 characters";
    }
    return "";
}

$EventTitle = $EventDate = $EventTime = $Venue = $Category = $AvailableSeats = $Description = "";
$EventTitleError = $EventDateError = $EventTimeError = $VenueError = $CategoryError = $AvailableSeatsError = $DescriptionError = "";
$Message = "";

if(isset($_COOKIE["last_event_category"]))
{
    $Category = $_COOKIE["last_event_category"];
}

if(isset($_POST["checkEvent"]))
{
    $EventTitle = trim($_POST["EventTitle"] ?? "");
    $EventTitleError = validateEventTitle($EventTitle);
    if($EventTitleError == "")
    {
        $db = new Database();
        if($db->eventTitleExist($EventTitle))
        {
            $EventTitleError = "Event Title Already Exists";
        }
    }
    echo $EventTitleError == "" ? "<span class='success'>Event Title Available</span>" : $EventTitleError;
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventTitle = trim($_POST["EventTitle"] ?? "");
    $EventDate = trim($_POST["EventDate"] ?? "");
    $EventTime = trim($_POST["EventTime"] ?? "");
    $Venue = trim($_POST["Venue"] ?? "");
    $Category = trim($_POST["Category"] ?? "");
    $AvailableSeats = trim($_POST["AvailableSeats"] ?? "");
    $Description = trim($_POST["Description"] ?? "");

    $EventTitleError = validateEventTitle($EventTitle);
    $EventDateError = validateEventDate($EventDate);
    $EventTimeError = validateEventTime($EventTime);
    $VenueError = validateVenue($Venue);
    $CategoryError = validateCategory($Category);
    $AvailableSeatsError = validateAvailableSeats($AvailableSeats);
    $DescriptionError = validateDescription($Description);

    if($EventTitleError == "" && $EventDateError == "" && $EventTimeError == "" && $VenueError == "" && $CategoryError == "" && $AvailableSeatsError == "" && $DescriptionError == "")
    {
        $_SESSION["last_added_event"] = $EventTitle;
        setcookie("last_event_category", $Category, time() + 86400, "/");
        $Message = "Event form validated successfully!";
        $db = new Database();
        if($db->eventTitleExist($EventTitle))
        {
            $EventTitleError = "Event Title Already Exists";
        }
        else if($db->createEvent($_SESSION["admin_id"] ?? "", $EventTitle, $EventDate, $EventTime, $Venue, $Category, (int)$AvailableSeats, $Description))
        {
            $_SESSION["last_added_event"] = $EventTitle;
            setcookie("last_event_category", $Category, time() + 86400, "/");
            $Message = "Event Added Successfully!";
            $EventTitle = $EventDate = $EventTime = $Venue = $AvailableSeats = $Description = "";
        }
        else
        {
            $Message = "Failed to add event, please try again";
        }
    }
}
?>
