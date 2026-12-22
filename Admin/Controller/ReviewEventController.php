<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
{
    header("Location: Login.php");
    exit();
}

$LoggedInAdmin = $_SESSION["username"] ?? ($_SESSION["admin_id"] ?? "Admin");

function validateEventID($EventID)
{
    if($EventID == "")
    {
        return "Event ID is Required";
    }
    if(!preg_match("/^EVT-\d{4}$/", $EventID))
    {
        return "Event ID must be in EVT-1234 format";
    }
    return "";
}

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

function validateOrganizerEmail($OrganizerEmail)
{
    if($OrganizerEmail == "")
    {
        return "Organizer Email is Required";
    }
    if(!filter_var($OrganizerEmail, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Organizer Email Address";
    }
    return "";
}

function validateDecision($Decision)
{
    if($Decision == "")
    {
        return "Decision is Required";
    }
    $allowedDecisions = ["Approve", "Reject"];
    if(!in_array($Decision, $allowedDecisions))
    {
        return "Please select a valid decision";
    }
    return "";
}

function validateReason($Decision, $Reason)
{
    if($Decision == "Reject")
    {
        if($Reason == "")
        {
            return "Rejection Reason is Required";
        }
        if(strlen($Reason) < 5 || strlen($Reason) > 300)
        {
            return "Rejection Reason must be between 5 and 300 characters";
        }
    }
    return "";
}

$EventID = $EventTitle = $OrganizerEmail = $Decision = $Reason = "";
$EventIDError = $EventTitleError = $OrganizerEmailError = $DecisionError = $ReasonError = "";
$Message = "";

if(isset($_COOKIE["last_review_decision"]))
{
    $Decision = $_COOKIE["last_review_decision"];
}

if(isset($_POST["checkEventID"]))
{
    $EventID = trim($_POST["EventID"] ?? "");
    $EventIDError = validateEventID($EventID);
    if($EventIDError == "")
    {
        $db = new Database();
        if($db->reviewExist($EventID))
        {
            $EventIDError = "Event Already Reviewed";
        }
    }
    echo $EventIDError == "" ? "<span class='success'>Event ID Ready for Review</span>" : $EventIDError;
    exit();
}

$db = new Database();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventID = trim($_POST["EventID"] ?? "");
    $EventTitle = trim($_POST["EventTitle"] ?? "");
    $OrganizerEmail = trim($_POST["OrganizerEmail"] ?? "");
    $Decision = trim($_POST["Decision"] ?? "");
    $Reason = trim($_POST["Reason"] ?? "");

    $EventIDError = validateEventID($EventID);
    $EventTitleError = validateEventTitle($EventTitle);
    $OrganizerEmailError = validateOrganizerEmail($OrganizerEmail);
    $DecisionError = validateDecision($Decision);
    $ReasonError = validateReason($Decision, $Reason);

    if($EventIDError == "" && $EventTitleError == "" && $OrganizerEmailError == "" && $DecisionError == "" && $ReasonError == "")
    {
        if($db->reviewExist($EventID))
        {
            $EventIDError = "Event Already Reviewed";
        }
        else if(!$db->organizerEmailExist($OrganizerEmail))
        {
            $OrganizerEmailError = "Organizer Email not found in organizers table";
        }
        else if($db->createEventReview($_SESSION["admin_id"] ?? "", $OrganizerEmail, $EventID, $EventTitle, $Decision, $Reason))
        {
            $_SESSION["last_reviewed_event"] = $EventID;
            setcookie("last_review_decision", $Decision, time() + 86400, "/");
            $Message = "Event Review Saved Successfully!";
            $EventID = $EventTitle = $OrganizerEmail = $Reason = "";
        }
        else
        {
            $Message = "Failed to save event review, please try again";
        }
    }
}

$Reviews = $db->getEventReviews();
?>
