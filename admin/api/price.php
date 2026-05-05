<?php
include "config.php";

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$value = isset($_POST['value']) ? (int)$_POST['value'] : 0;
$typePrice = isset($_POST['typePrice']) ? htmlspecialchars($_POST['typePrice']) : 'regular';

if ($id > 0) {
    if ($typePrice == 'regular') {
        $sql = "update #_product set regular_price = '$value' where id = '$id' limit 1";
        $result = $d->rawQuery($sql);
        echo ($result !== false) ? 'success' : 'error';
    } else {
        // Lấy giá cũ để tính discount
        $product = $d->rawQueryOne("select regular_price from #_product where id = '$id' limit 1");
        $regular_price = isset($product['regular_price']) ? (int)$product['regular_price'] : 0;
        $sale_price = $value;
        $discount = 0;
        if ($regular_price > 0 && $sale_price > 0 && $sale_price < $regular_price) {
            $discount = round(100 - ($sale_price * 100) / $regular_price, 0);
        }
        $sql = "update #_product set sale_price = '$sale_price', discount = '$discount' where id = '$id' limit 1";
        $result = $d->rawQuery($sql);
        echo ($result !== false) ? 'success' : 'error';
    }
} else {
    echo 'error';
}
