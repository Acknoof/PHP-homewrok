<?php
require_once __DIR__ . '/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_email') {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    if ($email) {
        try {
            $stmt = $pdo->prepare("INSERT INTO emails (email) VALUES (?)");
            $stmt->execute([$email]);
            $message = "Email 成功加入資料庫！";
            $message_type = "success";
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) { 
                $message = "該 Email 已存在於資料庫中。";
                $message_type = "error";
            } else {
                $message = "資料庫錯誤：" . $e->getMessage();
                $message_type = "error";
            }
        }
    } else {
        $message = "不合法的 Email 格式。";
        $message_type = "error";
    }
}


if (isset($_GET['get_emails'])) {
    $mode = $_GET['mode'] ?? 'all';
    $count = isset($_GET['count']) ? (int)$_GET['count'] : 0;

    if ($mode === 'random' && $count > 0) {
        $stmt = $pdo->prepare("SELECT email FROM emails ORDER BY RAND() LIMIT ?");
        $stmt->execute([$count]);
    } else {
        $stmt = $pdo->query("SELECT email FROM emails");
    }
    
    $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);
    header('Content-Type: application/json');
    echo json_encode($emails);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_ajax') {
    header('Content-Type: application/json');
    
    $to = $_POST['to'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $content = $_POST['content'] ?? '';

    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => '無效的收件者 Email']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                       // Gmail SMTP
        $mail->SMTPAuth   = true;                                   // 啟用驗證
        $mail->Username   = 'a1133362@mail.nuk.edu.tw';               // ⚠️請替換成你的 Gmail
        $mail->Password   = 'cnda qhla awea asmz';                 // ⚠️請替換成 16 位元應用程式密碼
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // TLS 加密
        $mail->Port       = 587;                                    // TLS 連接埠
        $mail->CharSet    = 'UTF-8';                                // 防止中文亂碼


        $mail->setFrom('a1133362@mail.nuk.edu.tw', '垃圾郵件寄送系統');
        $mail->addAddress($to);                                     


        $mail->isHTML(true);                                        
        $mail->Subject = $subject;
        $mail->Body    = nl2br(htmlspecialchars($content));         

        $mail->send();
        echo json_encode(['status' => 'success', 'email' => $to]);
        
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $mail->ErrorInfo]);
    }
    exit;
}

$total_emails = $pdo->query("SELECT COUNT(*) FROM emails")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>作業4 - 垃圾郵件寄送系統</title>
    <style>
        body { font-family: "Microsoft JhengHei", Arial, sans-serif; margin: 30px; background-color: #f4f7f6; color: #333; }
        .container { max-width: 700px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin: 0 auto; }
        h2, h3 { color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="number"], textarea, select {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .radio-group { margin: 10px 0; }
        .radio-group label { display: inline; font-weight: normal; margin-right: 15px; }
        button { background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #2980b9; }
        button:disabled { background-color: #95a5a6; cursor: not-allowed; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        /* 進度條外框與動態進度條 */
        #progress-container { display: none; margin-top: 20px; background-color: #e9ecef; border-radius: 4px; overflow: hidden; border: 1px solid #bdc3c7; }
        #progress-bar { width: 0%; height: 25px; background-color: #2ecc71; text-align: center; line-height: 25px; color: white; font-weight: bold; transition: width 0.2s; }
        #status-log { margin-top: 15px; max-height: 180px; overflow-y: auto; background: #222; color: #fff; padding: 10px; font-family: monospace; border-radius: 4px; font-size: 13px; line-height: 1.5; }
    </style>
</head>
<body>

<div class="container">
    <h2>【作業4】垃圾郵件寄送系統</h2>
    
    <?php if ($message): ?>
        <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3>A. 建構資料庫 (目前清單內共有: <?php echo $total_emails; ?> 筆)</h3>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add_email">
        <div class="form-group">
            <label for="email">輸入 Email 位址：</label>
            <input type="email" id="email" name="email" required placeholder="example@domain.com">
        </div>
        <button type="submit">加入資料庫</button>
    </form>

    <h3>B. 寄送郵件介面</h3>
    <form id="spamForm" onsubmit="startSending(event)">
        <div class="form-group">
            <label>1. 寄送範圍設定：</label>
            <div class="radio-group">
                <label><input type="radio" name="send_mode" value="all" checked onclick="toggleRandomInput(false)"> 全部寄送</label>
                <label><input type="radio" name="send_mode" value="random" onclick="toggleRandomInput(true)"> 隨機寄送幾筆</label>
            </div>
            <div id="random_count_div" style="display: none; margin-top: 5px;">
                <label for="random_count">隨機抽取筆數：</label>
                <input type="number" id="random_count" name="random_count" min="1" max="<?php echo $total_emails; ?>" value="1">
            </div>
        </div>

        <div class="form-group">
            <label for="interval">2. 設定寄送郵件間隔秒數：</label>
            <input type="number" id="interval" name="interval" min="0" step="0.5" value="1" required placeholder="例如：1">
        </div>

        <div class="form-group">
            <label for="subject">郵件標題：</label>
            <input type="text" id="subject" name="subject" required placeholder="請輸入主旨...">
        </div>

        <div class="form-group">
            <label for="content">郵件內容：</label>
            <textarea id="content" name="content" rows="5" required placeholder="請輸入內文..."></textarea>
        </div>

        <button type="submit" id="submitBtn">開始發送郵件</button>
    </form>

    <div id="progress-container">
        <div id="progress-bar">0%</div>
    </div>
    
    <div id="status-log" style="display: none;"></div>
</div>

<script>
function toggleRandomInput(show) {
    document.getElementById('random_count_div').style.display = show ? 'block' : 'none';
}

async function startSending(event) {
    event.preventDefault();
    
    const sendMode = document.querySelector('input[name="send_mode"]:checked').value;
    const randomCount = document.getElementById('random_count').value;
    const interval = parseFloat(document.getElementById('interval').value) * 1000; 
    const subject = document.getElementById('subject').value;
    const content = document.getElementById('content').value;
    
    const submitBtn = document.getElementById('submitBtn');
    const progressContainer = document.getElementById('progress-container');
    const progressBar = document.getElementById('progress-bar');
    const statusLog = document.getElementById('status-log');
    
    let url = `index.php?get_emails=1&mode=${sendMode}`;
    if (sendMode === 'random') {
        url += `&count=${randomCount}`;
    }
    
    submitBtn.disabled = true;
    statusLog.style.display = 'block';
    statusLog.innerHTML = '正在讀取目標郵件清單...<br>';
    
    try {
        const response = await fetch(url);
        const emailList = await response.json();
        
        if (emailList.length === 0) {
            statusLog.innerHTML += '<span style="color: #ff7675;">錯誤：找不到可寄送的 Email 地址。</span><br>';
            submitBtn.disabled = false;
            return;
        }
        
        progressContainer.style.display = 'block';
        progressBar.style.width = '0%';
        progressBar.innerText = '0%';
        
        let sentCount = 0;
        const total = emailList.length;
        
        statusLog.innerHTML += `準備發送任務：共 ${total} 筆，時間間隔 ${interval/1000} 秒...<br><hr>`;
        
        for (let i = 0; i < total; i++) {
            const email = emailList[i];
            
            const formData = new FormData();
            formData.append('action', 'send_ajax');
            formData.append('to', email);
            formData.append('subject', subject);
            formData.append('content', content);
            
            const sendRes = await fetch('index.php', {
                method: 'POST',
                body: formData
            });
            const result = await sendRes.json();
            
            sentCount++;
            const percentage = Math.round((sentCount / total) * 100);
            progressBar.style.width = `${percentage}%`;
            progressBar.innerText = `${percentage}%`;
            
            if (result.status === 'success') {
                statusLog.innerHTML += `[${sentCount}/${total}] <span style="color: #2ecc71;">成功</span> 寄送至: ${email}<br>`;
            } else {
                statusLog.innerHTML += `[${sentCount}/${total}] <span style="color: #e74c3c;">失敗</span> 寄送至: ${email} (原因: ${result.message})<br>`;
            }
            
            statusLog.scrollTop = statusLog.scrollHeight; /
      
            if (i < total - 1) {
                await new Promise(resolve => setTimeout(resolve, interval));
            }
        }
        
        statusLog.innerHTML += '<hr><b>恭喜！所有郵件排程發送任務已執行完畢。</b><br>';
        
    } catch (error) {
        statusLog.innerHTML += `<span style="color: #e74c3c;">系統發生異常: ${error.message}</span><br>`;
    } finally {
        submitBtn.disabled = false;
    }
}
</script>

</body>
</html>