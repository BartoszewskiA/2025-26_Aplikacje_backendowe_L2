<?php
session_start();
$users_json = file_get_contents('users.json');
$users_array = json_decode($users_json, true);
if (isset($_POST['user']) && isset($_POST['pass'])) {
    $kto = $_POST['user'];
    $haslo = hash("sha256", $_POST['pass']);
    $flaga = false;
    foreach ($users_array['uzytkownicy'] as $uzytkownik) {
        if ($uzytkownik['nazwa'] == $kto && $uzytkownik['haslo'] == $haslo) {
            $flaga = true;
            break;
        }
    }
    if ($flaga) $_SESSION['user'] = $kto;
    else
        echo "<br> <p>Błędny login lub hasło</p>";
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
    // echo crc32("111");
    // echo hash("sha256","111");
    if (!isset($_SESSION['user'])) {
        echo '<form action="" method="post">';
        echo '<input type="text" name="user" require /placeholder="Nazwa użytkownika"/>';
        echo '<br><br>';
        echo '<input type="password" name="pass" require placeholder="hasło"/>';
        echo '<br><br>';
        echo '<input type="submit" value="Zaloguj się"/>';
        echo '</form>';
    } else {
        echo "Witaj, " . $_SESSION['user'] . "! <br>";
        echo "<br><br>";
        echo '<form action="wyloguj.php" method="post">';
        echo '<input type="hidden" name="wyloguj" value="yes"/>';
        echo '<input type="submit" value="Wyloguj się"/>';
        echo '</form>';

    }
    ?>
</body>

</html>