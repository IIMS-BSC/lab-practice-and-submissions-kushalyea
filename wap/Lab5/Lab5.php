<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Structures</title>
</head>

<body>
    <?php

    // Control Structures
    // abcd = 12;
    $_2php = 0;
    $bad_punc = 0;


    // $abc = 12;
    // $total = 0;
    // $largest_so_far = 0;
    // echo ($abc);
    // echo ($total);
    // echo ($largest_so_far);
    // echo "<br>";
    ?>


    <!-- <?php
            $x = 2;
            $y = $x + 5;
            print $y;
            ?> -->

    <!-- <?php
            $x = 2;
            $y = $x + 5;
            print $x;
            ?> -->


    <!-- <?php
            $x = "15" + 27;
            echo ($x);
            echo ("\n");
            ?> -->

    <!-- <?php
            $x = 12;
            $y = 15 + $x++;
            echo "x is $x and y is $y\n";
            ?> -->

    <!-- <?php
            $x = 12;
            $y = 15 + $x;
            $x = $x + 1;
            echo "x is $x and y is $y\n";
            ?> -->

    <!-- <?php
            $first = 10;
            $second = 10.0;
            $third = "10";

            if ($first == 10) print "One ";
            if ($second == 10) print "Two ";
            if ($third == 10) print "Three ";

            if ($third === 10) print "Four ";
            if ($second === 10) print "Five ";
            if ($first === 10) print "Six";
            ?> -->

    <!-- <?php
            $ans = 12;
            if ($ans == 42) { // Changed condition from 42 to 12
                print "Hello world! \n";
            } else {
                print "Wrong answer \n";
            }
            ?> -->


    <!-- <?php
            for ($count = 10; $count <= 20; $count++) {
                echo "$count times 6 is " . $count * 6;
                echo "<br>";
            }
            ?> -->

    <!-- <?php
            $count = 10;
            while ($count <= 20) {
                echo "$count times 6 is " . $count * 6;
                echo "<br>";
                $count++;
            }
            ?> -->

    <!-- <?php
            $name = 'Hello ' . 'Kushal_Adhikari' . '!';
            echo $name . "\n";
            ?> -->

    <!-- <?php
            $value = 15;
            $msg = ($value < 15) ? "value smaller than 15" : "value greater than or equal to 15";
            echo ($msg . "\n\n");
            ?> -->

    <?php
    $a = 56;
    $b = 12;
    $c = $a / $b;
    echo "C: $c \n";
    $d = "100" + 36.25 + TRUE;
    echo "D: " . $d . "\n";
    echo "D2: " . (string) $d . "\n";
    $e = (int) 9.9 - 1;
    echo "E: $e \n";
    $f = "sam " . 25; 
    echo "F: $f \n";
    $g = "sam " . 25; 
    echo "G: $g \n";
    ?>
</body>

</html>