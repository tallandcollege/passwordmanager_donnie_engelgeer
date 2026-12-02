<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWmanager</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }

    require_once 'db.php';

    try {
        $stmt = $pdo->query("SELECT * FROM wachtwoorditems");
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
    ?>

    <h1>PWmanager</h1>

    <div class="box-container">

        <button type="button" onclick="window.location.href='logout.php'">
            Uitloggen
        </button>

        <button type="button" onclick="window.location.href='reset.php'">
            Reset hoofdwachtwoord
        </button>

        <br><br>

        <button type="button" onclick="window.location.href='add.php'">
            Toevoegen
        </button>

        <?php if (!empty($items)) {

            $categories = array_unique(array_filter(array_column($items, 'Categorie')));
            sort($categories);
        ?>

            <select id="categoryFilter" onchange="filterCategories()">
                <option value="all">Alle categorieën</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <br><br>

            <?php foreach ($items as $item) { ?>
                <table class="item-table" data-category="<?php echo htmlspecialchars($item['Categorie']); ?>">
                    <tbody>

                        <?php foreach ($item as $column => $value) { ?>

                            <tr>
                                <th>
                                    <?php echo htmlspecialchars($column); ?>
                                </th>

                                <td>
                                    <?php if ($column == 'Wachtwoord') { ?>

                                        <span class="value"
                                            data-password="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>">
                                            ••••••••
                                        </span>

                                        <button type="button" onclick="showPassword(this)">
                                            Toon
                                        </button>

                                        <button type="button" onclick="copyPassword(this)">
                                            Kopieer
                                        </button>

                                    <?php } else { ?>

                                        <?php echo htmlspecialchars($value); ?>

                                        <?php if ($column == 'Verversingsfrequentie') { ?>
                                            dagen
                                        <?php } ?>

                                    <?php } ?>
                                </td>
                            </tr>

                        <?php } ?>

                        <tr>
                            <td colspan="2">

                                <form action="edit.php" method="POST" style="display:inline;">
                                    <button type="submit"
                                        name="id"
                                        value="<?php echo $item['Id']; ?>">
                                        Aanpassen
                                    </button>
                                </form>

                                <form action="delete.php" method="POST" style="display:inline;">
                                    <button type="submit"
                                        name="id"
                                        value="<?php echo $item['Id']; ?>">
                                        Verwijderen
                                    </button>
                                </form>

                            </td>
                        </tr>
                    </tbody>
                </table>

            <?php } ?>

        <?php } else { ?>

            <p>Geen wachtwoorditems gevonden</p>

        <?php } ?>

    </div>

</body>

<script>
    function filterCategories() {
        var selectedCategory = document.getElementById('categoryFilter').value;

        var tables = document.querySelectorAll('.item-table');

        tables.forEach(function(table) {
            var category = table.dataset.category;

            if (selectedCategory === 'all' || category === selectedCategory) {
                table.style.display = '';
            } else {
                table.style.display = 'none';
            }
        });
    }

    function showPassword(btn) {
        var valueSpan = btn.closest('td').querySelector('.value');

        if (valueSpan.textContent.trim() === '••••••••') {
            valueSpan.textContent = valueSpan.dataset.password;
            btn.textContent = 'Verberg';
        } else {
            valueSpan.textContent = '••••••••';
            btn.textContent = 'Toon';
        }
    }

    function copyPassword(btn) {
        var valueSpan = btn.closest('td').querySelector('.value');
        var copyText = valueSpan.dataset.password || valueSpan.textContent.trim();

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(copyText).then(function() {
                btn.textContent = "Gekopieerd!";
                setTimeout(() => btn.textContent = "Kopieer", 1500);
            });
        } else {
            var textArea = document.createElement("textarea");
            textArea.value = copyText;
            textArea.style.position = "fixed";
            textArea.style.left = "-9999px";

            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);

            btn.textContent = "Gekopieerd!";
            setTimeout(() => btn.textContent = "Kopieer", 1500);
        }
    }
</script>

</html>