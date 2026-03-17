<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit();
}

$name = $_POST["name"] ?? "";
$companyName = $_POST["companyName"] ?? "";
$email = $_POST["email"] ?? "";
$age = $_POST["age"] ?? "";
$message = $_POST["message"] ?? "";

if ($name === "" || $companyName === "" || $email === "" || $age === "" || $message === "") {
    echo "必須項目が未入力です。入力をご確認ください。";
    exit();
}

$name = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
$companyName = htmlspecialchars($companyName, ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
$age = htmlspecialchars($age, ENT_QUOTES, "UTF-8");
$message = htmlspecialchars($message, ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>お問い合わせフォーム-確認画面</h2>
    </header>

    <div class="container">
        <aside>
            <ul>
                <li><a href="#section1">トップページ</a></li>
                <li><a href="#section2">人気投稿</a></li>
                <li><a href="#section3">エンジニアおすすめ商品</a></li>
                <li><a href="#section4">エンジニアおすすめ記事</a></li>
                <li><a href="#section5">投稿ページ</a></li>
            </ul>
        </aside>


        <main>
            <form action="send.php" method="POST">
                <table border="3">

                    <tr>
                        <th>お名前</th>
                        <td><?php echo $name; ?></td>

                    </tr>

                    <tr>
                        <th>会社名</th>
                        <td><?php echo $companyName; ?></td>

                    </tr>

                    <tr>
                        <th>メールアドレス</th>
                        <td><?php echo $email; ?></td>
                    </tr>

                    <tr>
                        <th>年齢</th>
                        <td><?php echo $age; ?></td>
                    </tr>

                    <tr>
                        <th>お問い合わせ内容</th>
                        <td><?php echo $message; ?></td>
                    </tr>
                </table>
                <!-- hiddenでデータを送る　-->
                <input type="hidden" name="name" value="<?php echo $name; ?>">
                <input type="hidden" name="companyName" value="<?php echo $companyName; ?>">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <input type="hidden" name="age" value="<?php echo $age; ?>">
                <input type="hidden" name="message" value="<?php echo $message; ?>">

                <br>

                <input type="button" value="戻る" onclick="history.back()">
                <input type="submit" value="送信">

            </form>
        </main>
    </div>

</body>

</html>