<?php
$oldguess = isset($_POST['guess']) ? $_POST['guess'] : '';
$message = false;

if (! isset($_POST['guess'])) {
    $message = "Missing guess parameter";
} else if (strlen($_POST['guess']) < 1) {
    $message = "Your guess is too short";
} else if (! is_numeric($_POST['guess'])) {
    $message = "Your guess is not a number";
} else if ($_POST['guess'] < 42) {
    $message = "Your guess is too low";
} else if ($_POST['guess'] > 42) {
    $message = "Your guess is too high";
} else {
    $message = "Congratulations - You are right";
}
?>
<html>

<head>
    <title>A Guessing Game</title>
</head>

<body style="font-family: sans-serif;">
    <p>Guessing game...</p>
    <form method="post">
        <p><label for="guess">Input Guess</label>
            <input type="text" name="guess" size="40" id="guess" value="<?= htmlentities($oldguess) ?>">
        </p>
        <input type="submit" />
    </form>
    <?php
    if ($message !== false) {
        echo ("<p>" . htmlentities($message) . "</p>\n");
    }
    ?>
    <pre>
$_POST:
<?php
echo htmlentities(print_r($_POST, true));
?>
</pre>
</body>

</html>