<?php
// 同樣需要載入自訂的 each 函式
function custom_each(&$array) {
    $res = array();
    $key = key($array);
    if($key !== null) {
        next($array);
        $res[1] = $res['value'] = $array[$key];
        $res[0] = $res['key'] = $key;
    } else {
        $res = false;
    }
    return $res;
}

if (isset($_GET["Id"])) {
    $id = $_GET["Id"];  // 取得URL參數
    
    // 檢查Cookie是否存在
    if (isset($_COOKIE[$id])) {
        // 存在，則刪除陣列Cookie
        while (list($name, $value) = custom_each($_COOKIE[$id])) {
            // 將時間設定為過去時間 (time() - 3600) 來清除 Cookie
            setcookie($id."[".$name."]", "", time()-3600);
        }
    }
}

header("Location: shoppingcart.php");  // 轉址回購物車
exit;
?>