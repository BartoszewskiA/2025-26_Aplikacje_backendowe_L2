<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>Dodawanie nowego użytkownika</h3>
    <?php
    if (isset($_POST['rejestracja'])) {
    echo '<form action="rejestracja.php" method="post">';
        echo '<input type="text" name="user" require /placeholder="Nazwa użytkownika" />';
        echo '<br><br>';
        echo '<input type="password" name="pass" require placeholder="hasło" />';
        echo '<br><br>';
        echo '<input type="submit" value="Zarejestruj się" />';
        echo '</form>';
    }
    ?>
</body>

</html>