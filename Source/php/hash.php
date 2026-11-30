<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];

    $stmt = $pdo->prepare('SELECT * FROM hoofdwachtwoorden LIMIT 1');
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $currentStoredPassword = $row['wachtwoord'];

    [$storedSalt, $storedDigest] = explode(':', $currentStoredPassword, 2);

    $inputDigest = hash('sha256', $storedSalt . $currentPassword);

    // echo "Database hash: " . $storedDigest;
    // echo "<br>";
    // echo "Input hash: " . $inputDigest;

    echo "<br>";

    if (hash_equals($storedDigest, $inputDigest)) {
        echo "Passwords match!";
        $newSalt = bin2hex(random_bytes(16));
        $newDigest = hash('sha256', $newSalt . $newPassword);
        $newStoredValue = $newSalt . ':' . $newDigest;

        $stmt = $pdo->prepare('UPDATE hoofdwachtwoorden SET wachtwoord = :newPassword');
        $stmt->bindParam(':newPassword', $newStoredValue);
        $stmt->execute();
        echo "Password updated successfully!";
    } else {
        echo "Passwords don't match!";
    }
}

//this code works, but the login.php file needs to be updated to use the new hashing method. The login.php file currently checks the password directly against the database, but now we need to check the hash and salt.