<?php
require_once 'db.php';
session_start();

$loginCheck = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $currentPassword = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM hoofdwachtwoorden LIMIT 1');
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $currentStoredPassword = $row['wachtwoord'];

    [$storedSalt, $storedDigest] = explode(':', $currentStoredPassword, 2);

    $inputDigest = hash('sha256', $storedSalt . $currentPassword);

    if ($inputDigest === $storedDigest) {
        $_SESSION['logged_in'] = true;

        header("Location: index.php");
        exit;
        // echo "Database hash: " . $storedDigest;
        // echo "<br>";
        // echo "Input hash: " . $inputDigest;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWmanager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>PWmanager</h1>
    <form action="login.php" method="POST">
        <label for="password">Wachtwoord:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <?php if (isset($_POST['password'])) {
            echo '<span style="color: red;">Onjuist hoofdwachtwoord ingevoerd</span><br>';
        } ?>
        <button type="submit">Login</button>
    </form>
</body>

</html>