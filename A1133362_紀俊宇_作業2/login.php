<?php
$error_msg = "";
if (isset($_GET['error'])) {
    $error_msg = "<font color='red'><b>登入失敗：帳號或密碼錯誤！請重新輸入。</b></font><br><br>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>夏令營 - 登入</title>
</head>
<body bgcolor="lightgreen">
    <center>
        <h2>夏令營報名系統 - 登入</h2>
        <hr>
        
        <?php echo $error_msg; ?>

        <form action="logincheck.php" method="POST">
            <table border="1" bgcolor="white" cellpadding="10">
                <tr>
                    <td>ID:</td>
                    <td><input type="text" name="uID" value="a" required></td>
                </tr>
                <tr>
                    <td>Password:</td>
                    <td><input type="password" name="uPWD" value="aaa" required></td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input type="submit" value="登入">
                    </th>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>