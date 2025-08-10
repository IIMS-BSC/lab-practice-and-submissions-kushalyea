<?php
// Model and Controller: Process form data
$oldguess = isset($_POST['guess']) ? $_POST['guess'] : '';
$message = false;

if (!isset($_POST['guess'])) {
    $message = "Missing guess parameter";
} elseif (strlen($_POST['guess']) < 1) {
    $message = "Your guess is too short";
} elseif (!is_numeric($_POST['guess'])) {
    $message = "Your guess is not a number";
} elseif ($_POST['guess'] < 42) {
    $message = "Your guess is too low";
} elseif ($_POST['guess'] > 42) {
    $message = "Your guess is too high";
} else {
    $message = "Congratulations - You are right";
}

// Capture $_POST and $_GET for display
$post_output = htmlentities(print_r($_POST, true));
$get_output = htmlentities(print_r($_GET, true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A Guessing Game</title>
</head>
<body style="font-family: sans-serif;">
    <!-- View: Guessing Game Form -->
    <p>Guessing game...</p>
    <form method="post">
        <p><label for="guess">Input Guess</label>
            <input type="text" name="guess" size="40" id="guess" value="<?= htmlentities($oldguess) ?>" />
        </p>
        <input type="submit" />
    </form>
    <pre>
$_POST:
<?= $post_output ?>
$_GET:
<?= $get_output ?>
    </pre>
    <?php if ($message !== false): ?>
        <p><?= htmlentities($message) ?></p>
    <?php endif; ?>

    <!-- View: Multi-Field Form -->
    <p>Many field types...</p>
    <form method="post" action="more.php">
        <p><label for="inp01">Account:</label>
            <input type="text" name="account" id="inp01" size="40">
        </p>
        <p><label for="inp02">Password:</label>
            <input type="password" name="pw" id="inp02" size="40">
        </p>
        <p><label for="inp10">Email:</label>
            <input type="email" name="email" id="inp10" size="40">
        </p>
        <p><label for="inp03">Nick Name:</label>
            <input type="text" name="nick" id="inp03" size="40">
        </p>
        <p>Gender:<br />
            <input type="radio" name="gender" value="male">Male<br>
            <input type="radio" name="gender" value="female">Female
        </p>
        <p>Preferred Time:<br />
            <input type="radio" name="when" value="am">AM<br>
            <input type="radio" name="when" value="pm" checked>PM
        </p>
        <p>Classes taken:<br />
            <input type="checkbox" name="class1" value="si502" checked>
            SI502 - Networked Tech<br>
            <input type="checkbox" name="class2" value="si539">
            SI539 - App Engine<br>
            <input type="checkbox" name="class3">
            SI543 - Java<br>
        </p>
        <p><label for="inp06">Which soda:
                <select name="soda" id="inp06">
                    <option value="0">-- Please Select --</option>
                    <option value="1">Coke</option>
                    <option value="2">Pepsi</option>
                    <option value="3">Mountain Dew</option>
                    <option value="4">Orange Juice</option>
                    <option value="5">Lemonade</option>
                </select>
        </p>
        <p><label for="inp07">Which snack:
                <select name="snack" id="inp07">
                    <option value="">-- Please Select --</option>
                    <option value="chips">Chips</option>
                    <option value="peanuts" selected>Peanuts</option>
                    <option value="cookie">Cookie</option>
                </select>
        </p>
        <p><label for="inp08">Tell us about yourself:<br />
                <textarea rows="10" cols="40" id="inp08" name="about">
I love building web sites in PHP and MySQL.
                </textarea>
        </p>
        <p><label for="inp09">Which are awesome?<br />
                <select multiple="multiple" name="code[]" id="inp09">
                    <option value="python">Python</option>
                    <option value="css">CSS</option>
                    <option value="html">HTML</option>
                    <option value="php">PHP</option>
                </select>
        </p>
        <p>
            <input type="submit" name="dopost" value="Submit" />
            <input type="button" onclick="location.href='http://www.wa4e.com/'; return false;" value="Escape">
        </p>
    </form>

    <p>HTML5 Input Types:</p>
    <form method="post">
        Select your favorite color:
        <input type="color" name="favcolor" value="#0000ff"><br />
        Birthday:
        <input type="date" name="bday" value="2013-09-02"><br />
        E-mail:
        <input type="email" name="email"><br />
        Quantity (between 1 and 5):
        <input type="number" name="quantity" min="1" max="5"><br />
        Add your homepage:
        <input type="url" name="homepage"><br />
        Telephone:
        <input type="tel" name="phone" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="9812345678"><br />
        Satisfaction Level (0 to 100):
        <input type="range" name="satisfaction" min="0" max="100" value="50"><br />
        <input type="submit" value="Submit Inputs" />
    </form>
</body>
</html>