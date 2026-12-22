<?php
require_once __DIR__ . "/../Model/db.php";

function validateFullName($FullName)
{
    if($FullName == "")
    {
        return "Please enter your full name";
    }
    return "";
}

function validateAdminID($AdminID)
{
    if($AdminID == "")
    {
        return "Please enter your Admin ID";
    }
    if(!preg_match("/^ADM-[0-9]{4}$/i", $AdminID))
    {
        return "Admin ID must look like ADM-1234";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Please enter your email";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Please enter a valid email";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Please enter your phone number";
    }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
    {
        return "Phone must be 11 digits starting with 013 - 019";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Please select your gender";
    }
    return "";
}

function validateAdminRole($AdminRole)
{
    if($AdminRole == "")
    {
        return "Please select an Admin Role";
    }
    return "";
}

function validatePermissions($Permissions)
{
    if(empty($Permissions))
    {
        return "Please select at least one permission";
    }
    return "";
}

function validateUserName($Username)
{
    if($Username == "")
    {
        return "Please enter your username";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Please enter your password";
    }
    if(strlen($Password) < 8)
    {
        return "Password must be at least 8 characters";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Please confirm your password";
    }
    if($Password !== $ConfirmPassword)
    {
        return "Passwords do not match";
    }
    return "";
}

$FullName = $AdminID = $Email = $Phone = $Gender = $AdminRole = $Username = $Password = $ConfirmPassword = "";
$Permissions = [];
$FullNameError = $AdminIDError = $EmailError = $PhoneError = $GenderError = $AdminRoleError = $PermissionError = $UsernameError = $PasswordError = $ConfirmPasswordError = "";
$ResultMessage = "";
$ResultClass = "";

if(isset($_POST["checkUser"]))
{
    $Username = trim($_POST["Username"] ?? "");
    $UsernameError = validateUsername($Username);
    if($UsernameError == "")
    {
        $db = new Database();
        if($db->adminExist("", $Username, ""))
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
    $AdminID = strtoupper(trim($_POST["AdminID"] ?? ""));
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Gender = $_POST["Gender"] ?? "";
    $AdminRole = $_POST["AdminRole"] ?? "";
    $Permissions = $_POST["Permission"] ?? [];
    $Username = trim($_POST["Username"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $FullNameError = validateFullName($FullName);
    $AdminIDError = validateAdminID($AdminID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $GenderError = validateGender($Gender);
    $AdminRoleError = validateAdminRole($AdminRole);
    $PermissionError = validatePermissions($Permissions);
    $UsernameError = validateUserName($Username);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

    if($FullNameError == "" && $AdminIDError == "" && $EmailError == "" && $PhoneError == "" && $GenderError == "" && $AdminRoleError == "" && $PermissionError == "" && $UsernameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new Database();
        $permissionText = implode(", ", $Permissions);

        if($db->adminExist($AdminID, $Username, $Email))
        {
            $AdminIDError = "Admin ID, Username or Email already exists";
            $ResultMessage = "Please fix the errors marked in red.";
            $ResultClass = "failed";
        }
        else if($db->createAdmin($FullName, $AdminID, $Email, $Phone, $Gender, $AdminRole, $permissionText, $Username, $Password))
        {
            header("Location: Login.php");
            exit();
        }
        else
        {
            $ResultMessage = "Registration Failed, try again";
            $ResultClass = "failed";
        }
    }
    else
    {
        $ResultMessage = "Please fix the errors marked in red.";
        $ResultClass = "failed";
    }
}
?>
