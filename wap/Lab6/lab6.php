<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 06 - PHP Tasks</title>
   
</head>
<body>
    <!-- Arrays: Integer Indices -->
    <div class="section">
        <h2>1. Integer Indices Array</h2>
        <?php
        $stuff = array("Hi", "There");
        echo $stuff[1], "<br>";
        ?>
    </div>

    <!-- Arrays: Key/Value and Dumping -->
    <div class="section">
        <h2>2. Key/Value Array and Dumping</h2>
        <?php
        $stuff = array("name" => "Kushal", "course" => "Web Application");
        echo "<h3>Using print_r:</h3>";
        echo "<pre>";
        print_r($stuff);
        echo "</pre>";
        echo "<h3>Using var_dump:</h3>";
        echo "<pre>";
        var_dump($stuff);
        echo "</pre>";
        ?>
    </div>

    <!-- Arrays: Loop Through Array -->
    <div class="section">
        <h2>3. Looping Through Fruit Array</h2>
        <?php
        $fruits = array("Banana", "Apple", "Pineapple", "Mango");
        for ($i = 0; $i < count($fruits); $i++) {
            echo "Fruit ", ($i + 1), ": ", $fruits[$i], "<br>";
        }
        ?>
    </div>

    <!-- Super Global $_GET -->
    <div class="section">
        <h2>4. Contents of $_GET Array</h2>
        <h3>Using print_r:</h3>
        <pre>
            <?php print_r($_GET); ?>
        </pre>
        <h3>Using var_dump:</h3>
        <pre>
            <?php var_dump($_GET); ?>
        </pre>
    </div>

    <!-- Built-in String Functions -->
    <div class="section">
        <h2>5. Built-in String Functions</h2>
        <?php
        echo strrev(" .dlrow olleH");
        echo str_repeat("Hip ", 2);
        echo strtoupper("hooray!");
        echo strlen("intro");
        ?>
    </div>

    <!-- String Length of Full Name -->
    <div class="section">
        <h2>6. Length of Full Name</h2>
        <?php
        $fullName = " Kushal Adhikari";
        echo "Length of $fullName's name: ", strlen($fullName), "<br>";
        ?>
    </div>

    <!-- Custom Function: greet -->
    <div class="section">
        <h2>7. Custom Function: greet</h2>
        <?php
        function greet() {
            echo "Hello<br>";
        }
        greet();
        greet();
        ?>
    </div>

    <!-- Custom Function: printLoop -->
    <div class="section">
        <h2>8. Custom Function with Loop</h2>
        <?php
        function printLoop() {
            for ($i = 0; $i < 10; $i++) {
                echo "I = ", $i, "<br>";
            }
        }
        echo "<h3>First call:</h3>";
        printLoop();
        echo "<h3>Second call:</h3>";
        printLoop();
        ?>
    </div>

    <!-- Call by Value -->
    <div class="section">
        <h2>9. Call by Value</h2>
        <?php
        function double($alias) {
            $alias = $alias * 2;
            return $alias;
        }
        $val = 10;
        $dval = double($val);
        echo "Value = $val Doubled = $dval<br>";
        ?>
    </div>

    <!-- Call by Reference -->
    <div class="section">
        <h2>10. Call by Reference</h2>
        <?php
        function triple(&$realthing) {
            $realthing = $realthing * 3;
        }
        $val = 10;
        triple($val);
        echo "Triple = $val<br>";
        ?>
    </div>

    <!-- Basic Return Function -->
    <div class="section">
        <h2>11. Basic Return Function</h2>
        <?php
        function greeting() {
            return "Hello";
        }
        $message = greeting();
        echo "$message  Kushal Adhikari<br>";
        ?>
    </div>

    <!-- Function with Parameters -->
    <div class="section">
        <h2>12. Function with Language Parameter</h2>
        <?php
        function howdy($lang = 'es') {
            if ($lang == 'es') return "Hola";
            if ($lang == 'fr') return "Bonjour";
            if ($lang == 'cn') return "Ni Hao";
            if ($lang == 'jp') return "Konichiwa";
            if ($lang == 'np') return "Namaste";
            return "Hello";
        }
        echo howdy('cn'), " Kushal Adhikari<br>";
        echo howdy('jp'), " Kushal Adhikari<br>";
        echo howdy('np'), " Kushal Adhikari<br>";
        ?>
    </div>

    <!-- Global Variables -->
    <div class="section">
        <h2>13. Global Variables</h2>
        <h3>Normal Scope</h3>
        <?php
        function tryzap() {
            $val = 100;
        }
        $val = 10;
        tryzap();
        echo "TryZap = $val<br>";
        ?>
        <h3>Global Scope</h3>
        <?php
        function dozap() {
            global $val;
            $val = 100;
        }
        $val = 10;
        dozap();
        echo "DoZap = $val<br>";
        ?>
    </div>
</body>
</html>