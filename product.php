<?php
$store_name = "IT Shop";
$product_name = "เมาส์ไร้สาย";
$price = 590.00;
$qty = 10;
$category = "อุปกรณ์คอมพิวเตอร์";
?>
<!DOCTYPE html>
<html>
<head>
    <title>แนะนำสินค้า - <?=$store_name?></title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; line-height: 1.6; }
        .card { border: 1px solid #be2222; padding: 20px; border-radius: 8px; display: inline-block; }
    </style>
</head>
<body>
    <div class="card">
        <h1>ร้าน: <?=$store_name?></h1>
        <p> ยินดีต้อนรับสู่ร้านค้า</p>
        <h3><?=$product_name?></h3>
        <p>ประเภท: <?=$category?></p>
        <p>ราคา: <?=$price?> บาท</p>
        <p>จำนวน: <?=$qty?> ชิ้น</p>
        <p>ขอบคุณทีใช้บริการ</p>
    </div>
</body>
</html>