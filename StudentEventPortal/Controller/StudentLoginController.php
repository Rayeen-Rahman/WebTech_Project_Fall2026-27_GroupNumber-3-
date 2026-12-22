<?php

require_once __DIR__ . "/../Model/Studentdb.php";

session_start();

function validateLoginID($StudentID)
{
    if ($StudentID == "")
    {
        return "Enter Student ID";
    }

    return "";
}

function validateLoginPassword($Password)
{
    if ($Password == "")
    {
        return "Enter Password";
    }

    return "";
}

$StudentID = $_COOKIE["remember_user"] ?? "";
$Password = "";

$IDError = "";
$PasswordError = "";
$LoginMessage = "";

$Remember = isset($_COOKIE["remember_user"]);

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $StudentID = trim($_POST["StudentID"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $Remember = isset($_POST["remember_me"]);

    $IDError = validateLoginID($StudentID);
    $PasswordError = validateLoginPassword($Password);

    if ($IDError == "" && $PasswordError == "")
    {
        $db = new Studentdb();

        $Student = $db->loginStudent($StudentID, $Password);

        if ($Student)
        {
            session_regenerate_id(true);

            $_SESSION["logged_in"] = true;
            $_SESSION["student_id"] = $Student["student_id"];
            $_SESSION["student_name"] = $Student["name"];

            if ($Remember)
            {
                setcookie(
                    "remember_user",
                    $StudentID,
                    time() + (86400 * 30),
                    "/"
                );
            }
            else
            {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: StudentEvent.php");
            exit();
        }
        else
        {
            $LoginMessage = "Invalid Student ID or Password";
        }
    }
}

?>
