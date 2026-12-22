<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($name)
{
    if ($name == "")
        return "Enter Your Name";
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{5,49}$/", $name))
        return "Name must be 6-50 characters: letters, spaces or dots only";
    return "";
}

function validatePhone($phone)
{
    if ($phone == "")
        return "Please Enter Your Phone Number";
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone))
        return "Please Enter a Valid Phone Number";
    return "";
}

function validateEmail($email)
{
    if ($email == "")
        return "Please Enter The Email";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        return "Please Enter The Right Email Format";
    return "";
}

function validateUsername($username)
{
    if ($username == "")
        return "Please Enter a Username";
    if (!preg_match("/^[a-zA-Z0-9_]{3,30}$/", $username))
        return "Username must be 3-30 characters (letters, numbers, underscore)";
    return "";
}

function validatePassword($password)
{
    if ($password == "")
        return "Please Enter Your Password";
    if (strlen($password) < 8)
        return "Password Must be at least 8 Char";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password))
        return "Password needs an uppercase, a lowercase, a number and a special character";
    return "";
}

function validateConfirm($password, $confirm)
{
    if ($confirm == "")
        return "Please Confirm Your Password";
    if ($password !== $confirm)
        return "Password Does Not Match";
    return "";
}

// AJAX username availability check
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["checkUser"])) {
    header("Content-Type: text/plain; charset=UTF-8");

    $username = trim($_POST["username"] ?? "");
    if ($username === "") {
        echo "";
        exit;
    }

    $validationMsg = validateUsername($username);
    if ($validationMsg !== "") {
        echo $validationMsg;
        exit;
    }

    $db = new Database();
    if ($db->usernameExist($username)) {
        echo "Username already taken";
    } else {
        echo "Username available";
    }
    exit;
}

$FullName = $PhoneNumber = $Email = $Username = "";
$NameError = $PhoneError = $EmailError = $UsernameError = $PasswordError = $ConfirmError = $FormError = "";
$SuccessMessage = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $FullName    = trim($_POST["FullName"] ?? "");
    $PhoneNumber = trim($_POST["PhoneNumber"] ?? "");
    $Email       = trim($_POST["Email"] ?? "");
    $Username    = trim($_POST["Username"] ?? "");
    $Password    = $_POST["Password"] ?? "";
    $Confirm     = $_POST["ConfirmPassword"] ?? "";

    $NameError     = validateName($FullName);
    $PhoneError    = validatePhone($PhoneNumber);
    $EmailError    = validateEmail($Email);
    $UsernameError = validateUsername($Username);
    $PasswordError = validatePassword($Password);
    $ConfirmError  = validateConfirm($Password, $Confirm);

    if (
        $NameError == "" &&
        $PhoneError == "" &&
        $EmailError == "" &&
        $UsernameError == "" &&
        $PasswordError == "" &&
        $ConfirmError == ""
    ) {
        $db = new Database();
        if ($db->emailExist($Email)) {
            $EmailError = "This email is already registered";
        } else if ($db->usernameExist($Username)) {
            $UsernameError = "This username is already taken";
        } else if ($db->createStudent($FullName, $PhoneNumber, $Email, $Username, $Password)) {
            $SuccessMessage = "Account created for " . $FullName . ". Please login.";
            $FullName = $PhoneNumber = $Email = $Username = "";
        } else {
            $FormError = "Registration Failed, try again";
        }
    }
}
?>
