<?php
for ($i = 1; $i <= 4; $i++) {
    if (!isset($_COOKIE['ban_' . $i]))
        $tab[] = $i;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($tab)) {
        // echo "<pre>";
        // echo print_r($tab);
        // echo "</pre>";
        $nr = $tab[rand(0, count($tab)-1)];
        setcookie('ban_'.$nr, "yes", time()+30*24*60*60);
    } else {
        for ($i = 1; $i <= 4; $i++) {
            setcookie('ban_' . $i);
        }
    }

    ?>
</body>
    <?php
    if (isset($tab))
        echo "<img src=\"grafikia_lab05/ban_$nr.png\" />";
    else
        echo "brawo ukończyłeś naszą kampanię reklamową";
    ?>
</html>