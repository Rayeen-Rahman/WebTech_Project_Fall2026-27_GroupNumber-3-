<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
{
    header("Location: Login.php");
    exit();
}

$LoggedInAdmin = $_SESSION["username"] ?? ($_SESSION["admin_id"] ?? "Admin");

function validateNoticeTitle($NoticeTitle)
{
    if($NoticeTitle == "")
    {
        return "Notice Title is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9 .,'-]{3,100}$/", $NoticeTitle))
    {
        return "Notice Title must be 3-100 characters (letters, numbers, spaces, basic punctuation)";
    }
    return "";
}

function validateTargetAudience($TargetAudience)
{
    if($TargetAudience == "")
    {
        return "Target Audience is Required";
    }
    $allowedAudience = ["All Users", "Students", "Organizers"];
    if(!in_array($TargetAudience, $allowedAudience))
    {
        return "Please select a valid target audience";
    }
    return "";
}

function validatePriority($Priority)
{
    if($Priority == "")
    {
        return "Priority is Required";
    }
    $allowedPriority = ["Normal", "Important", "Urgent"];
    if(!in_array($Priority, $allowedPriority))
    {
        return "Please select a valid priority";
    }
    return "";
}

function validatePublishDate($PublishDate)
{
    if($PublishDate == "")
    {
        return "Publish Date is Required";
    }
    $dateObj = DateTime::createFromFormat("Y-m-d", $PublishDate);
    if(!$dateObj || $dateObj->format("Y-m-d") !== $PublishDate)
    {
        return "Enter a valid publish date";
    }
    if($PublishDate < date("Y-m-d"))
    {
        return "Publish date cannot be in the past";
    }
    return "";
}

function validateExpiryDate($PublishDate, $ExpiryDate)
{
    if($ExpiryDate == "")
    {
        return "Expiry Date is Required";
    }
    $dateObj = DateTime::createFromFormat("Y-m-d", $ExpiryDate);
    if(!$dateObj || $dateObj->format("Y-m-d") !== $ExpiryDate)
    {
        return "Enter a valid expiry date";
    }
    if($PublishDate != "" && $ExpiryDate < $PublishDate)
    {
        return "Expiry date cannot be before publish date";
    }
    return "";
}

function validateNoticeMessage($NoticeMessage)
{
    if($NoticeMessage == "")
    {
        return "Notice Message is Required";
    }
    if(strlen($NoticeMessage) < 10 || strlen($NoticeMessage) > 1000)
    {
        return "Notice Message must be between 10 and 1000 characters";
    }
    return "";
}

$NoticeTitle = $TargetAudience = $Priority = $PublishDate = $ExpiryDate = $NoticeMessage = "";
$NoticeTitleError = $TargetAudienceError = $PriorityError = $PublishDateError = $ExpiryDateError = $NoticeMessageError = "";
$Message = "";

if(isset($_COOKIE["last_notice_audience"]))
{
    $TargetAudience = $_COOKIE["last_notice_audience"];
}

if(isset($_POST["checkNotice"]))
{
    $NoticeTitle = trim($_POST["NoticeTitle"] ?? "");
    $NoticeTitleError = validateNoticeTitle($NoticeTitle);
    if($NoticeTitleError == "")
    {
        $db = new Database();
        if($db->noticeTitleExist($NoticeTitle))
        {
            $NoticeTitleError = "Notice Title Already Exists";
        }
    }
    echo $NoticeTitleError == "" ? "<span class='success'>Notice Title Available</span>" : $NoticeTitleError;
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $NoticeTitle = trim($_POST["NoticeTitle"] ?? "");
    $TargetAudience = trim($_POST["TargetAudience"] ?? "");
    $Priority = trim($_POST["Priority"] ?? "");
    $PublishDate = trim($_POST["PublishDate"] ?? "");
    $ExpiryDate = trim($_POST["ExpiryDate"] ?? "");
    $NoticeMessage = trim($_POST["NoticeMessage"] ?? "");

    $NoticeTitleError = validateNoticeTitle($NoticeTitle);
    $TargetAudienceError = validateTargetAudience($TargetAudience);
    $PriorityError = validatePriority($Priority);
    $PublishDateError = validatePublishDate($PublishDate);
    $ExpiryDateError = validateExpiryDate($PublishDate, $ExpiryDate);
    $NoticeMessageError = validateNoticeMessage($NoticeMessage);

    if($NoticeTitleError == "" && $TargetAudienceError == "" && $PriorityError == "" && $PublishDateError == "" && $ExpiryDateError == "" && $NoticeMessageError == "")
    {
        $db = new Database();
        if($db->noticeTitleExist($NoticeTitle))
        {
            $NoticeTitleError = "Notice Title Already Exists";
        }
        else if($db->createNotice($_SESSION["admin_id"] ?? "", $NoticeTitle, $TargetAudience, $Priority, $PublishDate, $ExpiryDate, $NoticeMessage))
        {
            $_SESSION["last_notice_title"] = $NoticeTitle;
            setcookie("last_notice_audience", $TargetAudience, time() + 86400, "/");
            $Message = "Notice Published Successfully!";
            $NoticeTitle = $Priority = $PublishDate = $ExpiryDate = $NoticeMessage = "";
        }
        else
        {
            $Message = "Failed to publish notice, please try again";
        }
    }
}
?>
