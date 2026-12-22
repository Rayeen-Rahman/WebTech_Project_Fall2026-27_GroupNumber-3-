<?php

require_once __DIR__ . "/../Model/Studentdb.php";

function validateStudentName($Name)
{
    if ($Name == "")
    {
        return "Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "Enter a valid name";
    }

    return "";
}

function validateStudentID($StudentID)
{
    if ($StudentID == "")
    {
        return "Enter Student ID";
    }

    if (!preg_match("/^[a-zA-Z0-9_-]{3,20}$/", $StudentID))
    {
        return "Student ID must be 3-20 characters";
    }

    return "";
}

function validateStudentEmail($Email)
{
    if ($Email == "")
    {
        return "Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address";
    }

    return "";
}

function validateStudentPhone($Phone)
{
    if ($Phone == "")
    {
        return "Phone Number Is Required";
    }

    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi phone number";
    }

    return "";
}

function validateDepartment($Department)
{
    if ($Department == "")
    {
        return "Select your department";
    }

    return "";
}

function validateStudentPassword($Password)
{
    if ($Password == "")
    {
        return "Password Is Required";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $Password))
    {
        return "Password must contain 8 characters, uppercase, lowercase and number";
    }

    return "";
}

$Name = "";
$StudentID = "";
$Email = "";
$Phone = "";
$Department = "";

$NameError = "";
$IDError = "";
$EmailError = "";
$PhoneError = "";
$DepartmentError = "";
$PasswordError = "";
$ConfirmError = "";

$ResultText = "";

// AJAX Student ID checking

if (isset($_POST["checkUser"]))
{
    $StudentID = trim($_POST["StudentID"] ?? "");

    $IDError = validateStudentID($StudentID);

    if ($IDError == "")
    {
        $db = new Studentdb();

        if ($db->studentExist($StudentID, ""))
        {
            $IDError = "Student ID Already Exists";
        }
    }

    echo $IDError == ""
        ? "<span class='success'>Student ID Available</span>"
        : $IDError;

    exit();
}

// Registration

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $StudentID = trim($_POST["StudentID"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Department = trim($_POST["Department"] ?? "");

    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

    $NameError = validateStudentName($Name);
    $IDError = validateStudentID($StudentID);
    $EmailError = validateStudentEmail($Email);
    $PhoneError = validateStudentPhone($Phone);
    $DepartmentError = validateDepartment($Department);
    $PasswordError = validateStudentPassword($Password);

    if ($ConfirmPassword == "")
    {
        $ConfirmError = "Confirm Password Is Required";
    }
    else if ($Password != $ConfirmPassword)
    {
        $ConfirmError = "Passwords do not match";
    }

    if (
        $NameError == "" &&
        $IDError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $DepartmentError == "" &&
        $PasswordError == "" &&
        $ConfirmError == ""
    )
    {
        $db = new Studentdb();

        if ($db->studentExist($StudentID, $Email))
        {
            $IDError = "Student ID or Email Already Exists";
        }
        else if ($db->createStudent(
            $Name,
            $StudentID,
            $Email,
            $Phone,
            $Department,
            $Password
        ))
        {
            header("Location: StudentLogin.php");
            exit();
        }
        else
        {
            $ResultText = "Registration Failed, try again";
        }
    }
}

?>
