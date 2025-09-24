<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        define('DOLAR', 1.18);
        $euro = 35;

        $cambio = DOLAR *$euro;

        echo ("De ".$euro." euros a ".$cambio." dolares");
    ?>
</body>
</html>