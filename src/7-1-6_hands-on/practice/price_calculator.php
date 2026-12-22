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
?>
</body>
</html>