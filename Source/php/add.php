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
    session_start();
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }

    require_once 'db.php'; ?>
    <h1>PWmanager</h1>
    <button type="button" onclick="window.location.href='index.php'">
            Terug
    </button>


    <form action="save.php" method="POST">

        <table class="form-table">
            <tbody>

                <tr>
                    <td>
                        <label for="Gebruikersnaam">Gebruikersnaam</label>
                    </td>
                    <td>
                        <input type="text" id="Gebruikersnaam" name="Gebruikersnaam"
                            placeholder="Gebruikersnaam" required>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="Wachtwoord">Wachtwoord</label>
                    </td>
                    <td>
                        <input type="password" id="Wachtwoord" name="Wachtwoord"
                            placeholder="Wachtwoord" required>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="Url">Url</label>
                    </td>
                    <td>
                        <input type="text" id="Url" name="Url"
                            placeholder="Url" required>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="Wachtwoord-Verversingsfrequentie">
                            Verversingsfrequentie wachtwoord:
                        </label>
                    </td>
                    <td>
                        <select id="Wachtwoord-Verversingsfrequentie"
                            name="Wachtwoord-Verversingsfrequentie">
                            <option value="" disabled selected>Kies een periode</option>
                            <option value="7">Elke week</option>
                            <option value="14">Elke 2 weken</option>
                            <option value="30">Elke maand</option>
                            <option value="60">Elke 2 maanden</option>
                            <option value="120">Elke 4 maanden</option>
                            <option value="180">Elke 6 maanden</option>
                            <option value="365">Elk jaar</option>
                            <option value="0">Nooit</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="Categorie">Categorie:</label>
                    </td>
                    <td>
                        <select id="Categorie" name="Categorie">
                            <option value="" disabled selected>Kies een categorie</option>
                            <option value="werk">Werk</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="reizen">Reizen</option>
                            <option value="school">School</option>
                            <option value="overig">Overig</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="Opmerking">Opmerking</label>
                    </td>
                    <td>
                        <textarea id="Opmerking" name="Opmerking"
                            placeholder="Opmerking"></textarea>
                    </td>
                </tr>

            </tbody>
        </table>

        <input type="hidden" name="action" value="save">

        <button type="submit">Opslaan</button>

    </form>

</body>

</html>