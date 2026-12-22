<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../Model/db.php";

function validateEmailLogin($email)
{
    if ($email === "") {
        return "Email is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address";
    }
    return "";
}

function validatePasswordLogin($password)
{
    if ($password === "") {
        return "Password is required";
    }
    return "";
}

$Email = "";
$EmailError = "";
$PasswordError = "";
$FormError = "";
$SuccessMessage = "";
$Remember = false;

if (isset($_COOKIE["remember_email"])) {
    $Email = $_COOKIE["remember_email"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Email    = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError    = validateEmailLogin($Email);
    $PasswordError = validatePasswordLogin($Password);

    if ($EmailError === "" && $PasswordError === "") {
        $db = new Database();
        $user = $db->loginUser($Email, $Password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["name"]      = $user["name"];
            $_SESSION["email"]     = $user["email"];
            $_SESSION["username"]  = $user["username"];
            $_SESSION["role"]      = $user["role"];

            if ($Remember) {
                setcookie("remember_email", $Email, time() + 86400, "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            $SuccessMessage = "Welcome back, " . $user["name"] . "!";
            
            // header("Location: Dashboard.php");
            // exit();
        } else {
            $FormError = "Invalid email or password";
        }
        
    }
}
?>
