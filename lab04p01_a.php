<?php
function wypisz()
{
    $nazwa_pliku = 'forum.txt';
    if (!file_exists($nazwa_pliku) || !is_readable($nazwa_pliku)) {
        echo "<p>Plik nie istnieje.</p>";
        return;
    }
    $forum_string = file_get_contents($nazwa_pliku);
    $forum_array = explode('{NW}', $forum_string);
    // echo "<pre>";
    // echo print_r($forum_array);
    // echo "</pre>";
    foreach ($forum_array as $wpis) {
        if (!empty(trim($wpis))) {
            echo "<p>\n";
            echo trim($wpis);
            echo "\n</p>\n";
            echo "<hr>";
        }
    }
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
    wypisz();
    ?>
    <form action="lab04p01_dodaj.php" method="post">
        <label for="nowa_notatka">Nowa notatka:</label><br>
        <textarea name="nowa_notatka" id="nowa_notatka" cols="30" rows="10" required></textarea><br><br>
        <input type="submit" value="Dodaj notatkę">
</body>

</html>