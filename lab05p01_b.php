<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_POST['log'])) {
        setcookie('licznik',"");
        setcookie('odwiedziny',"");
    }
    ?>
    <h3>Licznik zresetowany</h3>
    <a href="lab05p01.php">Powrót do strony głównej</a>
</body>

</html>