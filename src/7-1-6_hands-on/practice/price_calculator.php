<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品価格計算</title>
</head>
<body>
<?php
// 変数の定義
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;

// 計算処理
$subtotal = $price * $quantity;
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount;

// 結果の表示
echo "商品名: " . $product_name . "<br>";
echo "単価: " . number_format($price) . "円<br>";
echo "数量: " . $quantity . "個<br>";
echo "小計: " . number_format($subtotal) . "円<br>";
echo "消費税(" . ($tax_rate * 100) . "%): " . number_format($tax_amount) . "円<br>";
echo "<strong>合計金額: " . number_format($total) . "円</strong>";

for ($i = 0; $i < 10; $i++) {
    echo $i . "回目のこんにちは！<br>";
}

for ($i = 10; $i >= 1; $i--) {
    echo $i . "...<br>";
}
echo "スタート！";

$fruits = ["りんご", "バナナ", "みかん"];

foreach ($fruits as $fruit) {
   echo $fruit ."はおいしい！<br>";
}
$scores = [
    "国語" => 80,
    "数学" => 95,
    "英語" => 72,
];

forreach ($scores as $subject => $score) {
    echo $subject . "の点数は、" . $score ."点です。 <br>";

}

for ($i = 1; $i <= 10; $i++) {
    if ($i === 5) {
        break;
    }
    echo $i . "<br>";
}

for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 === 0) {
        continue;
    }
    echo $i . "<br>";
}

$fruits = ['りんご', 'バナナ', 'みかん'];
echo $fruits[0]; //"りんご"(インデックスは０ぁら始まる)

$user = ['name' => '山田', 'age' => 30];
echo $user['name'];

$fruits = ['りんご', 'バナナ'];
$fruits[] = 'みかん';
$fruits[] = 'ぶどう';
print_r($fruits);

$user = [
    'name' = '山田 太郎'
];
$user['age'] = 30;
$user['email'] = 'yamada@example.com';
print_r($user);

$fruits = ['りんご', 'バナナ', 'みかん'];
$fruits[1] = 'ぶどう';
print_r($fruits);

$user = ['name' => '山田', 'age' => 30];
$user['age'] = 31;
echo $user['age'];

$fruits = ['バナナ', 'バナナ', 'みかん'];
unset($fruits[1]);
$fruits = array_values($fruits);
print_r($fruits);

$user = ['name' => '山田', 'age' => 30];
print_r($user);
var_dump($user);

$fruits =['りんご', 'バナナ', 'みかん'];
if(in_array('バナナ', $fruits)) {
    echo 'バナナがあります！';
}

$fruits = ['りんご', 'バナナ'];
array_push($fruits, 'みかん', 'ぶどう');
print_r($fruits);

$fruits1 = ['りんご', 'バナナ'];
$fruits2 = ['みかん', 'ぶどう'];
$all_fruits = array_merge($fruits1, $fruits2);
print_r($all_fruits);

$user = ['name' =>'山田', 'age' => 30];
if (array_key_exists('email', $user)) {
    echo 'メールアドレスがあります';
} else {
    echo 'メールアドレスがありません';
}

$users = [
    ['name' => '山田', 'age' => 30],
    ['name' => '佐藤', 'age' => 25],
    ['name' => '鈴木', 'age' => 35],
];

foreach ($users as $user) {
    echo '名前: ' . $user['name'] . '、年齢: ' . $user['age'] . '歳<br>';
}

foreach ($users as $user) {
    echo '名前: ' . $user['name'] . '、年齢: ' . $user['age'] . '歳<br>';
}

$scores = [
    '国語' => 80,
    '数学' => 95,
    '英語' => 72,
];

foreach ($scores as $subject => $score) {
    echo $subject . ' : ' . $score . '点<br>';
}
?>
</body>
</html>