<?php

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: contact.php");
    exit();
}

$name = $_POST["name"];
$companyName = $_POST["companyName"];
$email = $_POST["email"];
$age = $_POST["age"];
$message = $_POST["message"];

$to = "test@example.com";
$subject = "お問い合わせが届きました";

$body =
"名前：" . $name . "\n" .
"会社名：" . $companyName . "\n" .
"メール：" . $email . "\n" .
"年齢：" . $age . "\n" .
"お問い合わせ内容：\n" . $message;

$result = true;

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム・送信完了画面</title>
</head>

<body>
    <h1>お問い合わせフォーム・送信完了画面</h1>

    <?php
   if($result){
   echo "<h2>お問い合わせが送信されました。ありがとうございます！</h2>";
   } else {
    echo"<h2>メール送信に失敗しました。</h2>";
   }

    ?>

    <p>
        <a href="contact.php">お問い合わせフォームに戻る</a>
    </p>
</body>

</html>