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
    $url = 'users.json';
    if(isset($_POST['user']) && isset($_POST['pass']) &&
    !empty($_POST['user']) && !empty($_POST['pass']))
    {
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        if(file_exists($url))
        {
            $users_json = file_get_contents("users.json");
            $users_array = json_decode($users_json, true);
            //    echo "<pre>";
            //    echo print_r($users_array['uzytkownicy']);
            //    echo "</pre>";
            foreach($users_array['uzytkownicy'] as $uzytkownik)
            {
                if($uzytkownik['nazwa']==$user && 
                $uzytkownik['haslo'] == hash("sha256", $pass))
                {
                    $_SESSION['user'] = $user;
                    break;
                }
                    
            }
        }
    } else
    {
        echo "<p>Pola Użytkownio i Hasło muszą być wypełnione</p><br>";
    }
    ?>



    <?php
    if (!isset($_SESSION['user'])) {
        echo '<form action="" method="post">';
        echo '<input type="text" name="user" require /placeholder="Nazwa użytkownika"/>';
        echo '<br><br>';
        echo '<input type="password" name="pass" require placeholder="hasło"/>';
        echo '<br><br>';
        echo '<input type="submit" value="Zaloguj się"/>';
        echo '</form>';
        echo "<br>";
        echo '<form action="panel_rejestracji.php" method="post">';
        echo '<input type="hidden" name="rejestracja">';
        echo '<input type="submit" value="Zarejestruj się">';
        echo '</form> ';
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