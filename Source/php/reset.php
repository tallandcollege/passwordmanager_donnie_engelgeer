<?php
require_once 'db.php';
session_start();
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include 'hash.php';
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
    <button type="button" onclick="window.location.href='index.php'">
            Terug
    </button>
    <form action="reset.php" method="POST">
        <label for="currentPassword">Huidige Wachtwoord:</label>
        <input type="password" id="currentPassword" name="currentPassword" required>
        <br>
        <label for="newPassword">Nieuwe Wachtwoord:</label>
        <input type="password" id="newPassword" name="newPassword" required>
        <br>
        <?php if (isset($_POST['currentPassword'])) {
        echo '<span style="color: red;">Onjuist hoofdwachtwoord ingevoerd</span><br>';
        } ?>
        <button type="submit">Reset</button>
    </form>
</body>
</html>
