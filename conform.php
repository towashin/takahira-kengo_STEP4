<?php
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('不正なリクエストです。');
    }

    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_NUMBER_INT);
    $number = filter_input(INPUT_POST, 'number', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $question = filter_input(INPUT_POST, 'question', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);

    $errors = [];

    if (!preg_match('/^[a-zA-Zぁ-んァ-ヶ一-龥]+$/u', $name)) {
        $errors[] = '名前はひらがな、カタカナ、漢字、英字のみで使用できます。';
    }

    if (!is_numeric($age) || $age < 0 || $age > 150) {
        $errors[] = '年齢は0から150の間で入力してください。';
    }

    if ($number && !preg_match('/^[0-9\-]+$/', $number)) {
        $errors[] = '電話番号は半角数字とハイフンのみ使用できます。';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'メールアドレスの形式が正しくありません。';
    }

    if ($address && !preg_match('/^[a-zA-Zぁ-んァ-ヶ一-龥]+$/u', $address)) {
        $errors[] = '住所はひらがな、カタカナ、漢字、英字のみ仕様できます。';
    }

    if (empty($errors)) {
        $gender_display = ($gender === 'male') ? '男性' : '女性';
        $output = <<<EOD
        <h2>入力内容</h2>
        <p><strong>名前:</strong> {$name}</p>
        <p><strong>年齢:</strong> {$age}歳</p>
        <p><strong>電話番号:</strong> {$number}</p>
        <p><strong>メールアドレス:</strong> {$email}</p>
        <p><strong>住所:</strong> {$address}</p>
        <p><strong>質問:</strong> {$question}</p>
        <p><strong>性別:</strong> {$gender_display}</p>
        <p>送信が完了しました！</p>
        EOD;
    } else {
        $error_messages = implode('<br>', array_map('htmlspecialchars', $errors));
        $output = "<h2>エラー</h2><p>{$error_messages}</p>";
    }
} else {
    $output = '<h2>エラー</h2><p>フォームから送信してください。</p>';
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        p {
            margin-bottom: 10px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h1>入力内容確認</h1>
    <?php echo $output; ?>
    <p><a href="index.html">フォームに戻る</a></p>
</body>
</html>