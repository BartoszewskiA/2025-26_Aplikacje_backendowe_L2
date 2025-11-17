 <?php
    function oblicz()
    {
        if (!isset($_GET['a']) || !isset($_GET['b']) || !isset($_GET['c'])) {
            echo 'Proszę wypełnić formularz w pliku <a href="lab03p01_a.html">lab03p01_a.html</a>.';
            return;
        }
        if (!is_numeric($_GET['a']) || !is_numeric($_GET['b']) || !is_numeric($_GET['c'])) {
            echo 'Wszystkie wartości muszą być liczbami.';
            return;
        }
        $a = $_GET['a'];
        $b = $_GET['b'];
        $c = $_GET['c'];

        if ($a == 0) {
            echo "To nie jest równanie kwadratowe (a nie może być równe 0).";
            return;
        }

        $delta = $b * $b - 4 * $a * $c;
        echo "Wartość delty: $delta<br>";
        if ($delta > 0) {
            $x1 = (-$b - sqrt($delta)) / (2 * $a);
            $x2 = (-$b + sqrt($delta)) / (2 * $a);
            echo "Równanie ma dwa pierwiastki rzeczywiste: x1 = $x1 oraz x2 = $x2";
        } elseif ($delta == 0) {
            $x = -$b / (2 * $a);
            echo "Równanie ma jeden podwójny pierwiastek rzeczywisty: x = $x";
        } else {
            echo "Równanie nie ma pierwiastków rzeczywistych.";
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
        oblicz();
        ?>
 </body>

 </html>