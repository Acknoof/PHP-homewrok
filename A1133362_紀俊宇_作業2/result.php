<?php
if(!isset($_POST["student_name"])){
    header("Location: login.php");
    exit;
}

date_default_timezone_set("Asia/Taipei");
$submitTime = date("Y-m-d H:i:s");
?>
<HTML>
<HEAD>
    <TITLE>報名結果</TITLE>
</HEAD>
<BODY BGCOLOR="lightgreen">
    <CENTER>
        <H1><FONT COLOR="DARKBLUE">報名成功！</FONT></H1>
        <HR>
    </CENTER>

    <?php
    $operatorUser = $_POST["operatorUser"];
    $student_name = $_POST["student_name"];
    $gender       = $_POST["gender"] == "male" ? "男" : "女";
    $phone        = $_POST["phone"];
    $camp_session = $_POST["camp_session"] == "1" ? "第一梯次 (7/1 - 7/5)" : "第二梯次 (7/15 - 7/19)";
    
    $uDate  = $_POST["uDate"];
    $uEmail = $_POST["uEmail"];

    echo "<CENTER>";
    echo "<TABLE BORDER='1' BGCOLOR='white' CELLPADDING='8'>";
    
    echo "<TR><TH COLSPAN='2' BGCOLOR='#ffffcc'>系統資訊</TH></TR>";
    echo "<TR><TD>填表操作者：</TD><TD>" . htmlspecialchars($operatorUser) . "</TD></TR>";
    echo "<TR><TD>送件時間：</TD><TD>" . $submitTime . "</TD></TR>";

    echo "<TR><TH COLSPAN='2' BGCOLOR='#e0f7fa'>基本報名資料</TH></TR>";
    echo "<TR><TD>學員姓名：</TD><TD>" . htmlspecialchars($student_name) . "</TD></TR>";
    echo "<TR><TD>性別：</TD><TD>" . htmlspecialchars($gender) . "</TD></TR>";
    echo "<TR><TD>聯絡電話：</TD><TD>" . htmlspecialchars($phone) . "</TD></TR>";
    echo "<TR><TD>參加梯次：</TD><TD>" . htmlspecialchars($camp_session) . "</TD></TR>";
    
    echo "<TR><TH COLSPAN='2' BGCOLOR='#e0f7fa'>擴充資料</TH></TR>";
    echo "<TR><TD>出生年月日：</TD><TD>" . htmlspecialchars($uDate) . "</TD></TR>";
    echo "<TR><TD>聯絡信箱：</TD><TD>" . htmlspecialchars($uEmail) . "</TD></TR>";

    echo "<TR><TD>上傳的大頭照：</TD><TD>";
    if(isset($_FILES["uFile"]) && $_FILES["uFile"]["error"] == 0){
        echo "<FONT COLOR='BLUE'>" . htmlspecialchars($_FILES["uFile"]["name"]) . "</FONT>";
    } else {
        echo "<FONT COLOR='GRAY'>未上傳檔案</FONT>";
    }
    echo "</TD></TR>";

    echo "</TABLE>";
    echo "</CENTER>";
    ?>
    
    <CENTER>
        <BR><BR>
        <A HREF="form.php?user=<?php echo urlencode($operatorUser); ?>">回上一頁修改</A> | 
        <A HREF="login.php">登出系統</A>
    </CENTER>
</BODY>
</HTML>