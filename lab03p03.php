<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    if (!isset($_GET['username']) || !isset($_GET['email'])) {
        echo '<form action="" method="get">';
        echo '<label for="username">Username:</label>';
        echo '<input type="text" id="username" name="username"><br><br>';
        echo '<label for="email">Email:</label>';
        echo '<input type="email" id="email" name="email"><br><br>';
        echo '<input type="submit" value="Submit">';
        echo '</form>';
    } else {
        $user = $_GET['username'];
        $email = $_GET['email'];
        echo "Witaj, $user! Twój email to $email.";
    }
    ?>
</body>

</html>