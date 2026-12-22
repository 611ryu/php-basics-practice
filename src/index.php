<?php
// src/index.php
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>はじめてのPHP</title>
</head>

<body>
    <h1>PHPの世界へようこそ！</h1>
    <p>PHPを使って、動的なコンテンツを表示してみましょう。</p>
    <p>1 + 1 は、<?php echo 1 + 1; ?> です。</p>
    <p>現在の日時は、<?php echo date("Y年m月d日 H時i分s秒"); ?> です。</p>
    <?php

    echo "Hello, World!";
    echo "Hello, PHP!";

    echo '<p>HTMLタグも、そのまま出力できます。</p>';
    echo 123;
    echo 10 + 5;
    $name = "山田太郎";
    $age = 30;

    echo $name;
    echo $age;

    $age = 31;
    echo $age;
    $fruits = ['りんご', 'バナナ', 'みかん'];
    echo $fruits[0]; // りんご
    echo $fruits[1]; //バナナ
    echo $fruits[2]; //みかん
    
    ＄fruits[] = 'ぶどう';
    echo $fruits[3]; //ぶどう
    $scores = [
        '国語' => 80,
        '数学' => 95,
        '英語' => 72,
    ];
    echo $scores['国語']; // 80
    echo $scores['数学']; // 95
    echo $scores['英語']; // 72
    
    $scores['理科'] = 88;
    echo $scores['理科']; // 88
    $products = [
        ['name' => 'ノートPC', 'price' => 80000],
        ['name' => 'マウス', 'price' => 3000],
        ['name' => 'キーボード', 'price' => 5000],
    ];
    echo $products[0]['name'];
    echo $products[1]['price'];
    $last_name = '山田';
    $first_name = '太郎';
    $full_name = $last_name . $first_name;
    echo '<br>' . $full_name;
    echo '<br>私の名前は、 ' . $full_name . 'です。';
    $name = '佐藤';
    echo "<br>こんにちは、{$name}さん";
    $name = '佐藤';
    $age = 25;
    echo "私の名前は、$name です。年齢は、$age 歳です。";
    echo '私の名前は、$name です。年齢は、 $age 歳です。';
    $a = 10;
    $b = 3;
    echo '<br>' . ($a + $b);
    echo '<br>' . ($a - $b);
    echo '<br>' . ($a * $b);
    echo '<br>' . ($a / $b);
    echo '<br>' . ($a % $b);
    echo '<br>' . ($a ** $b);
    $price = 1500;
    $quantity = 3;
    $tax_rate = 0.10;
    $subtotal = $price * $quantity;
    echo "小計: " . $subtotal . "円";
    $total = $subtotal * (1 + $tax_rate);
    echo "税込合計: " . $total . "円";
    $number = 7;
    if ($number % 2 === 0) {
        echo $number . "は偶数です。";
    } else {
        echo $number . "は奇数です。";
    }
    $value = 15;
    if ($value % 3 == 0) {
        echo $value . "は3の倍数です。";
    }
    $age = 20;
    $name = "田中";

    echo $age == 20;
    echo $age > 18;
    echo $age < 18;

    echo $name == "田中";
    echo $name != "佐藤";
    $number = 5;
    $string = '5';
    echo '<br>' . ($number == $string);
    echo '<br>' . ($number === $string);
    $age = 25;
    $has_license = true;
    if ($age >= 18 && $has_license) {
        echo "運転できます。";
    }
    $is_member = false;
    $has_coupon = true;
    if ($is_member || $has_coupon) {
        echo "割引が適用されます。";
    }
    $is_member = false;
    if (!$is_member) {
        echo "ログインしてください";
    }
    $username = "admin";
    $password = "secret";
    $is_active = true;
    if ($username === "admin" && $password === "secret" && $is_active) {
        echo "ログイン成功";
    } else {
        echo "ログイン失敗";
    }
    $role = "editor";
    if ($role === "admin" || $role === "editor") {
        echo "編集画面にアクセスできます";
    }
    $score = 100;
    $score += 10;
    echo $score;
    $score -= 30;
    echo $score;
    $score *= 2;
    echo $score;
    $message = "こんにちは";
    $message .= "、世界！";
    echo $message;

    $count = 5;
    echo $count++;
    echo $count;

    echo ++$count;

    echo $count--;
    echo $count;

    $result = 2 + 3 * 4;
    echo $result;

    $result = (2 + 3) * 4;
    echo $result;

    $age = 25;
    $is_student = true;

    if ($age >= 18 && $is_student || $age >= 65) {
        echo "割引が対象です";
    }
    if (($age >= 18 && $is_student) || $age >= 65) {
        echo "割引が対象です";
    }
    ?>
</body>

</html>