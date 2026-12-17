<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
{
    header("Location: Login.php");
    exit();
}

$LoggedInAdmin = $_SESSION["username"] ?? ($_SESSION["admin_id"] ?? "Admin");

function validateFullName($FullName)
{
    if($FullName == "")
    {
        return "Full Name is Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validateUserID($UserID)
{
    if($UserID == "")
    {
        return "User ID is Required";
    }
    if(!preg_match("/^USR-\d{4}$/", $UserID))
    {
        return "User ID must be in USR-1234 format";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email is Required";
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
        return "Phone Number is Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateUserType($UserType)
{
    if($UserType == "")
    {
        return "User Type is Required";
    }
    $allowedTypes = ["Organizer", "Student"];
    if(!in_array($UserType, $allowedTypes))
    {
        return "Please select a valid user type";
    }
    return "";
}

function validateUsername($Username)
{
    if($Username == "")
    {
        return "Username is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $Username))
    {
        return "Username must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password is Required";
    }
    if(strlen($Password) < 8)
    {
        return "Password must be at least 8 characters";
    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password is Required";
    }
    if($Password !== $ConfirmPassword)
    {
        return "Passwords do not match";
    }
    return "";
}

$FullName = $UserID = $Email = $Phone = $UserType = $Username = "";
$FullNameError = $UserIDError = $EmailError = $PhoneError = $UserTypeError = $UsernameError = $PasswordError = $ConfirmPasswordError = "";
$Message = "";

if(isset($_COOKIE["last_user_type"]))
{
    $UserType = $_COOKIE["last_user_type"];
}

if(isset($_POST["checkUser"]))
{
    $Username = trim($_POST["Username"] ?? "");
    $UsernameError = validateUsername($Username);
    if($UsernameError == "")
    {
        $db = new Database();
        if($db->userExist("", $Username, ""))
        {
            $UsernameError = "Username Already Exists";
        }
    }
    echo $UsernameError == "" ? "<span class='success'>Username Available</span>" : $UsernameError;
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $FullName = trim($_POST["FullName"] ?? "");
    $UserID = trim($_POST["UserID"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $UserType = trim($_POST["UserType"] ?? "");
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $FullNameError = validateFullName($FullName);
    $UserIDError = validateUserID($UserID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $UserTypeError = validateUserType($UserType);
    $UsernameError = validateUsername($Username);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

    if($FullNameError == "" && $UserIDError == "" && $EmailError == "" && $PhoneError == "" && $UserTypeError == "" && $UsernameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new Database();
        if($db->userExist($UserID, $Username, $Email))
        {
            $UsernameError = "User ID, Username, or Email Already Exists";
        }
        else if($db->createUser($_SESSION["admin_id"] ?? "", $FullName, $UserID, $Email, $Phone, $UserType, $Username, $Password))
        {
            $_SESSION["last_added_user"] = $Username;
            setcookie("last_user_type", $UserType, time() + 86400, "/");
            $Message = "User Added Successfully!";
            $FullName = $UserID = $Email = $Phone = $Username = "";
        }
        else
        {
            $Message = "Failed to add user, please try again";
        }
    }
}
?>
