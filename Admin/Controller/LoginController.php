<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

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

$AdminID = "";
$Password = "";
$AdminIDError = "";
$PasswordError = "";
$Message = "";
$ResultClass = "";
$Remember = false;

// Pre-fill Admin ID if the remember cookie is already set
if(isset($_COOKIE["remember_user"]))
{
    $AdminID = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $AdminID = strtoupper(trim($_POST["AdminID"] ?? ""));
    $Password = $_POST["Password"] ?? "";
    $Remember = isset($_POST["Remember"]);

    $AdminIDError = validateAdminID($AdminID);
    $PasswordError = validatePassword($Password);

    if($AdminIDError == "" && $PasswordError == "")
    {
        $db = new Database();
        $Admin = $db->loginAdmin($AdminID, $Password);

        if($Admin)
        {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["admin_id"] = $Admin["admin_id"];
            $_SESSION["username"] = $Admin["username"];

            $Message = "Logged In Success";
            $ResultClass = "success";

            if($Remember)
            {
                setcookie("remember_user", $AdminID, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 86400, "/");
            }
        }
        else
        {
            $Message = "Invalid Admin ID or Password";
            $ResultClass = "failed";
        }
    }
    else
    {
        $Message = "Please fix the errors marked in red.";
        $ResultClass = "failed";
    }
}
?>
