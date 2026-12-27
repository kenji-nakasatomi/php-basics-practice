<?php

//商品名
$product_name = "ノートパソコン";
//単価
$price = 80000;
//数量
$quantity = 2;
//消費税の係数(10%)
$tax_rate = 0.1;
//小計
$subtotal = $price * $quantity;
//消費税額
$tax_amount = $tax_rate * $subtotal;
//合計金額
$total = $subtotal + $tax_amount;

echo '<br>';
echo "商品名: " . $product_name . "<br>";
echo "単価: " . $price . "円" . "<br>";
echo "数量:" . $quantity . "個" . "<br>";
echo "消費税(10%):" . $tax_amount . "円" . "<br>";
echo "合計金額:" . $total . "円" . "<br>";









