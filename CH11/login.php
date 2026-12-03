<?php
session_start();  // 啟用交談期
$username = "";
$password = "";

// 取得表單欄位值
if (isset($_POST["Username"]))
   $username = $_POST["Username"];
if (isset($_POST["Password"]))
   $password = $_POST["Password"];

if ($username != "" && $password != "") {
   // 【請修改這裡】把 "myschool" 改成你在 phpMyAdmin 左側看到的實際資料庫名稱
   $db_name = "myschool"; 

   $link = mysqli_connect("localhost", "root", "", $db_name);

   // 檢查連線是否成功並印出
   if (!$link) {
      die("資料庫連線失敗：" . mysqli_connect_error());
   }

   $sql = "SELECT * FROM students WHERE password='" . $password . "' AND username='" . $username . "'";
   
   // 執行 SQL 查詢
   $result = mysqli_query($link, $sql);
   
   // 檢查是否有查到該位學生資料，並在畫面上印出來
   if (mysqli_num_rows($result) > 0) {
      echo "<h3 style='color:green; text-align:center;'>登入成功！歡迎 " . $username . "</h3>";
   } else {
      echo "<h3 style='color:red; text-align:center;'>登入失敗：帳號或密碼錯誤！</h3>";
   }

   mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>會員登入</title>
</head>
<body>

<form action="login.php" method="post">
    <table align="center" bgcolor="#FFCC99">
        <tr>
            <td>
                <font size="2">使用者名稱:</font>
            </td>
            <td>
                <input type="text" name="Username" size="15" maxlength="10" />
            </td>
        </tr>
        <tr>
            <td>
                <font size="2">使用者密碼:</font>
            </td>
            <td>
                <input type="password" name="Password" size="15" maxlength="10" />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="登入網站" />
            </td>
        </tr>
    </table>
</form>

</body>
</html>