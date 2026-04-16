<?php
$cookie_user = isset($_COOKIE["user_id"]) ? $_COOKIE["user_id"] : "";
$error_msg = isset($_GET['error']) ? "<font color='red'><b>登入失敗！請檢查帳號密碼。</b></font><br>" : "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>系統登入</title>
</head>
<body bgcolor="lightblue">
    <center>
        <h2>角色權限管理系統 - 登入</h2>
        <hr>
        <?php echo $error_msg; ?>
        <form action="logincheck.php" method="POST">
            <table border="1" bgcolor="white" cellpadding="10">
                <tr>
                    <td>帳號 (ID):</td>
                    <td><input type="text" name="uID" value="<?php echo htmlspecialchars($cookie_user); ?>" required></td>
                </tr>
                <tr>
                    <td>密碼 (PWD):</td>
                    <td><input type="password" name="uPWD" required></td>
                </tr>
                <tr>
                    <td>角色類型:</td>
                    <td>
                        <select name="role">
                            <option value="student">學生 (帳號:student/123)</option>
                            <option value="teacher">教師 (帳號:teacher/456)</option>
                            <option value="admin">管理者 (帳號:admin/789)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input type="submit" value="登入">
                        <input type="button" value="清除 ID Cookie" onclick="location.href='clearcookie.php'">
                    </th>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>