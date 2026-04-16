<?php
session_start();
if (!isset($_SESSION["login_user"])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION["role"];
$name = $_SESSION["name"];
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>主控台</title></head>
<body bgcolor="whitesmoke">
    <center>
        <h1>歡迎回來，<?php echo $name; ?>！</h1>
        <p>您的身份是：<b><?php echo strtoupper($role); ?></b></p>
        <hr>

        <table border="1" width="500" bgcolor="white" cellpadding="15">
            <tr><th>您的權限內容</th></tr>
            <tr>
                <td align="center">
                    <?php if ($role == "admin"): ?>
                        <p style="color:red">★ 管理員專區：您可以修改系統設定與刪除帳號。</p>
                        <button>進入伺服器管理</button>
                    <?php elseif ($role == "teacher"): ?>
                        <p style="color:blue">★ 教師專區：您可以批改作業與登錄成績。</p>
                        <button>查看學生名單</button>
                    <?php else: ?>
                        <p style="color:green">★ 學生專區：您可以查看課程資訊與繳交作業。</p>
                        <button>填寫夏令營報名表</button>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <br>
        <a href="logout.php">登出系統 (銷毀 Session)</a>
    </center>
</body>
</html>