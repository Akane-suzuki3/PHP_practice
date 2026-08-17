<?php

$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;


$total_price = $price * $quantity;
$tax_amount = $total_price * $tax_rate;
$final_price = $total_price + $tax_amount;


echo "商品名: " . $product_name . "<br>";
echo "単価: " . number_format($price) . "円<br>";
echo "数量: " . $quantity . "<br>";
echo "合計金額: " . number_format($total_price) . "円<br>";
echo "消費税: " . number_format($tax_amount) . "円<br>";
echo "合計金額: " . number_format($final_price) . "円<br>";