<?php
session_start();

$users = [
    "student" => ["pwd" => "123", "name" => "a"],
    "teacher" => ["pwd" => "456", "name" => "t"],
    "admin"   => ["pwd" => "789", "name" => "admin"]
];

$uID = $_POST["uID"];
$uPWD = $_POST["uPWD"];
$role = $_POST["role"];

if (isset($users[$uID]) && $users[$uID]["pwd"] == $uPWD) {
    // 1. 設定 Session
    $_SESSION["login_user"] = $uID;
    $_SESSION["role"] = $role;
    $_SESSION["name"] = $users[$uID]["name"];

    setcookie("user_id", $uID, time() + 7 * 24 * 60 * 60);

    header("Location: dashboard.php");
} else {
    header("Location: login.php?error=1");
}
?>