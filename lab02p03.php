<!DOCTYPE html>
<html lang="en">
<?php
$ile = 121;
$tablica = array();
for ($i = 0; $i < $ile; $i++) {
    $tablica[] = mt_rand(1, 100);
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css"
        href="styl.css">
</head>

<body>
    <?php
    $kolumny = 10;
    $wiersze = ceil($ile / $kolumny);
    echo "<table>\n";
    for ($i = 0; $i < $wiersze; $i++) {
        echo "<tr>\n";
        for ($j = 0; $j < $kolumny; $j++) {
            if($i * $kolumny + $j < $ile) 
                echo "<td>" . $tablica[$i * $kolumny + $j] . "</td>";
            else
                echo "<td></td>";
        }
        echo "</tr>\n";
    }
    echo "</table>\n";
    ?>
</body>

</html>