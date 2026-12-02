<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWmanager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    require_once 'db.php';

    session_start();

    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }

    try {

        $stmt = $pdo->prepare("SELECT * FROM wachtwoorditems WHERE Id = :id");
        $stmt->execute(['id' => $_POST['id']]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
    ?>
    <h1>PWmanager</h1>
    <button type="button" onclick="window.location.href='index.php'">
            Terug
    </button>

    <form action="save.php" method="POST">

        <table class="form-table">
            <tbody>

                <tr>
                    <td><label for="Gebruikersnaam">Gebruikersnaam</label></td>
                    <td>
                        <input type="text" id="Gebruikersnaam" name="Gebruikersnaam" placeholder="Gebruikersnaam" value="<?php echo $item['Gebruikersnaam']; ?>" required>
                    </td>
                </tr>

                <tr>
                    <td><label for="Wachtwoord">Wachtwoord</label></td>
                    <td>
                        <input type="password" id="Wachtwoord" name="Wachtwoord" placeholder="Wachtwoord" value="<?php echo $item['Wachtwoord']; ?>" required>
                    </td>
                </tr>

                <tr>
                    <td><label for="Url">Url</label></td>
                    <td>
                        <input type="text" id="Url" name="Url" placeholder="Url" value="<?php echo $item['Url']; ?>" required>
                    </td>
                </tr>

                <?php $freq = $item['Verversingsfrequentie'] ?? ''; ?>

                <tr>
                    <td><label for="Wachtwoord-Verversingsfrequentie">Verversingsfrequentie wachtwoord:</label></td>
                    <td>
                        <select id="Wachtwoord-Verversingsfrequentie" name="Wachtwoord-Verversingsfrequentie">
                            <option value="" disabled <?php if ($freq === '') echo 'selected'; ?>>Kies een periode</option>
                            <option value="7" <?php if ($freq == '7') echo 'selected'; ?>>Elke week</option>
                            <option value="14" <?php if ($freq == '14') echo 'selected'; ?>>Elke 2 weken</option>
                            <option value="30" <?php if ($freq == '30') echo 'selected'; ?>>Elke maand</option>
                            <option value="60" <?php if ($freq == '60') echo 'selected'; ?>>Elke 2 maanden</option>
                            <option value="120" <?php if ($freq == '120') echo 'selected'; ?>>Elke 4 maanden</option>
                            <option value="180" <?php if ($freq == '180') echo 'selected'; ?>>Elke 6 maanden</option>
                            <option value="365" <?php if ($freq == '365') echo 'selected'; ?>>Elk jaar</option>
                            <option value="0" <?php if ($freq === '0' || $freq === 0) echo 'selected'; ?>>Nooit</option>
                        </select>
                    </td>
                </tr>

                <?php $cat = strtolower($item['Categorie'] ?? ''); ?>

                <tr>
                    <td><label for="Categorie">Categorie:</label></td>
                    <td>
                        <select id="Categorie" name="Categorie">
                            <option value="" disabled <?php if ($cat === '') echo 'selected'; ?>>Kies een categorie</option>
                            <option value="werk" <?php if ($cat === 'werk') echo 'selected'; ?>>Werk</option>
                            <option value="entertainment" <?php if ($cat === 'entertainment') echo 'selected'; ?>>Entertainment</option>
                            <option value="reizen" <?php if ($cat === 'reizen') echo 'selected'; ?>>Reizen</option>
                            <option value="school" <?php if ($cat === 'school') echo 'selected'; ?>>School</option>
                            <option value="overig" <?php if ($cat === 'overig') echo 'selected'; ?>>Overig</option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <td><label for="Opmerking">Opmerking</label></td>
                    <td>
                        <textarea id="Opmerking" name="Opmerking" placeholder="Opmerking"><?php echo $item['Opmerking']; ?></textarea>
                    </td>
                </tr>

            </tbody>
        </table>

        <input type="hidden" name="Id" value="<?php echo $item['Id']; ?>">

        <input type="hidden" name="action" value="edit">

        <button type="submit">Opslaan</button>

    </form>

</body>

</html>