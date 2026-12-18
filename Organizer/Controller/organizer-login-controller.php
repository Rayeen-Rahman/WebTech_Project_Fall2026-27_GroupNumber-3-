<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

function validateOrganizerID($OrganizerID)
{
    if($OrganizerID == "")
    {
        return "Organizer ID Required";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $OrganizerID))
    {
        return "Organizer ID must be 4-20 characters";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) < 8)
    {
        
        return "Password Must be at least 8 characters";
    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain uppercase, lowercase, number and special character";
    }
    return "";
}


// Initialize Variables

$OrganizerID = $Email = $Password = "";
$OrganizerIDError = $EmailError = $PasswordError = "";
$ResultText = "";
$Remember = false;


// Registration Success Message

if(isset($_SESSION["registration_message"]))
{
    $ResultText = $_SESSION["registration_message"];
    unset($_SESSION["registration_message"]);
}


// Read Cookie

if(isset($_COOKIE["registered_organizer"]))
{
    $OrganizerID = $_COOKIE["registered_organizer"];
}

if(isset($_COOKIE["remember_organizer"]))
{
    $OrganizerID = $_COOKIE["remember_organizer"];
    $Remember = true;
}


// POST Method

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $OrganizerID = trim($_POST["OrganizerID"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $OrganizerIDError = validateOrganizerID($OrganizerID);
    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if($OrganizerIDError == "" && $EmailError == "" && $PasswordError == "")
    {
        $db = new Database();
        $organizer = $db->loginOrganizer($OrganizerID, $Email, $Password);

        if($organizer)
        {
            session_regenerate_id(true);

            $_SESSION["logged_in"] = true;
            $_SESSION["organizer_db_id"] = $organizer["id"];
            $_SESSION["organizer_id"] = $organizer["organizer_id"];
            $_SESSION["organizer_email"] = $organizer["email"];
            $_SESSION["club_name"] = $organizer["club_name"];

            if($Remember)
            {
                setcookie("remember_organizer", $OrganizerID, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_organizer", "", time() - 86400, "/");
            }
            header("Location: organizer-create-events.php");
            exit();

            $ResultText = "Login Successful!";

           
        }
        else
        {
            $ResultText = "Invalid Organizer ID, Email or Password";
        }
    }
}
?>
