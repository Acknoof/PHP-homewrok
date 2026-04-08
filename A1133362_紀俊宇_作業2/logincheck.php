<?php
$fID = "jerry";
$fPWD = "1234";

if(isset($_POST["uID"]) && isset($_POST["uPWD"])){

    $uID = $_POST["uID"];
    $uPWD = $_POST["uPWD"];

    if($fID == $uID && $fPWD == $uPWD){
        header("Location: form.php?user=" . urlencode($uID));
        exit;
    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>