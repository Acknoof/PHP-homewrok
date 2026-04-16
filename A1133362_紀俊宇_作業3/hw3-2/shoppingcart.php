<?php
// 自訂 each() 函式以解決 PHP 7.2+ 廢棄內建 each() 的問題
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
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>檢視購物車</title>
</head>
<body>
    <table border="1" style="border-collapse: collapse;">
        <tr bgcolor="#cccccc">
            <th>功能</th><th>編號</th><th>名稱</th><th>價格</th><th>數量</th>
        </tr>
        <?php
        $flag = false;
        $total = 0;

        // 取得每一個鍵值的內容
        while (list($arr, $value) = custom_each($_COOKIE)) {
            // 檢查COOKIE名稱是否存在，且為陣列 (排除 PHPSESSID 等其他Cookie)
            if (isset($_COOKIE[$arr]) && is_array($_COOKIE[$arr])) {
                // 切換顯示色彩
                if ($flag) {
                    $flag = false;
                    $color = "#FF99CC";
                } else {
                    $flag = true;
                    $color = "#99FFCC";
                }

                echo "<tr bgcolor='".$color."'>";
                echo "<td><a href='delete.php?Id=".$arr."'>刪除</a></td>";
                
                $price = 0;
                $quantity = 0;
                
                // 顯示選購的商品資料
                while (list($name, $value) = custom_each($_COOKIE[$arr])) {
                    echo "<td>" . $value . "</td>";
                    if ($name == "Price") $price = $value;
                    if ($name == "Quantity") $quantity = $value;
                }
                $total += $price * $quantity;  // 計算總金額
                echo "</tr>";
            }
        }
        
        if ($total == 0) {
            echo "<tr><td colspan='5' align='center'>購物車是空的</td></tr>";
        } else {
            echo "<tr><td colspan='5' align='right'>總金額 = NT$".$total."元</td></tr>";
        }
        ?>
    </table>
    <hr>
    <a href="catalog.php">商品目錄</a> | <a href="shoppingcart.php">檢視購物車</a>
</body>
</html>