<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

function validateClubName($ClubName)
{
    if($ClubName == "")
    {
        return "Club Name Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $ClubName))
    {
        return "Club Name must contain 3-50 letters, spaces or dots";
    }
    return "";
}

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

function validateDepartment($Department)
{
    if($Department == "")
    {
        return "Department Required";
    }
    if(!in_array($Department, array("CSE", "EEE", "BBA", "English", "Other")))
    {
        return "Select a valid Department";
    }
    return "";
}

function validateContactName($ContactName)
{
    if($ContactName == "")
    {
        return "Contact Name Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $ContactName))
    {
        return "Contact Name must contain 3-50 letters, spaces or dots";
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

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi phone number";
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

function validateConfirmPassword($ConfirmPassword, $Password)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Required";
    }
    if($ConfirmPassword != $Password)
    {
        return "Passwords Do Not Match";
    }
    return "";
}


// Initialize Variables

$ClubName = $OrganizerID = $Department = $ContactName = "";
$Email = $Phone = $Password = $ConfirmPassword = "";

$ClubNameError = $OrganizerIDError = $DepartmentError = "";
$ContactNameError = $EmailError = $PhoneError = "";
$PasswordError = $ConfirmPasswordError = "";

$ResultText = "";


// AJAX Check Organizer ID
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkOrganizer"])) {
    $OrganizerID = trim($_POST["OrganizerID"] ?? "");
    $idErr = validateOrganizerID($OrganizerID);
    if ($idErr !== "") {
        echo $idErr;
        exit();
    }
    $db = new Database();
    if ($db->organizerExist($OrganizerID, "")) {
        echo "Organizer ID already exists";
    } else {
        echo "Organizer ID available";
    }
    exit();
}

// AJAX Check Email
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkEmail"])) {
    $Email = trim($_POST["Email"] ?? "");
    $emailErr = validateEmail($Email);
    if ($emailErr !== "") {
        echo $emailErr;
        exit();
    }
    $db = new Database();
    if ($db->organizerExist("", $Email)) {
        echo "Email already exists";
    } else {
        echo "Email available";
    }
    exit();
}

// AJAX Check Phone
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkPhone"])) {
    $Phone = trim($_POST["Phone"] ?? "");
    $phoneErr = validatePhone($Phone);
    if ($phoneErr !== "") {
        echo $phoneErr;
        exit();
    }
    $db = new Database();
    if ($db->phoneExist($Phone)) {
        echo "Phone number already exists";
    } else {
        echo "Phone number available";
    }
    exit();
}

// POST Method

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $ClubName = trim($_POST["ClubName"] ?? "");
    $OrganizerID = trim($_POST["OrganizerID"] ?? "");
    $Department = trim($_POST["Department"] ?? "");
    $ContactName = trim($_POST["ContactName"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $ClubNameError = validateClubName($ClubName);
    $OrganizerIDError = validateOrganizerID($OrganizerID);
    $DepartmentError = validateDepartment($Department);
    $ContactNameError = validateContactName($ContactName);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($ConfirmPassword, $Password);

    if($ClubNameError == "" && $OrganizerIDError == "" &&
       $DepartmentError == "" && $ContactNameError == "" &&
       $EmailError == "" && $PhoneError == "" &&
       $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new Database();
        if($db->organizerExist($OrganizerID, $Email))
        {
            $OrganizerIDError = "Organizer ID or Email Already Exists";
        }
        else if($db->phoneExist($Phone))
        {
            $PhoneError = "Phone Number Already Exists";
        }
        else if($db->createOrganizer($ClubName, $OrganizerID, $Department, $ContactName, $Email, $Phone, $Password))
        {
            $_SESSION["registration_message"] = "Registration Successful! Please Login.";

            // Save Organizer ID in Cookie for 1 day
            setcookie("registered_organizer", $OrganizerID, time() + 86400, "/");

            header("Location: organizer-login.php");
            exit();
        }
        else
        {
            $ResultText = "Registration Failed, try again";
        }
    }
}
?>
