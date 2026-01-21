<?php
// auteur: zhulide myumyun
// functie: hoofdindex pagina

require_once __DIR__ . '/../vendor/autoload.php';

use CrudFietsen\Classes\Database;
use CrudFietsen\Classes\FietsCrud;

$database = Database::getInstance();
$fietsCrud = new FietsCrud($database->getConnection());

$fietsen = $fietsCrud->getAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Crud Fietsen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Crud Fietsen</h1>
    <nav>
        <a href='insert.php'>Toevoegen nieuwe fiets</a>
    </nav><br>
    
    <table>
        <tr>
            <th>id</th>
            <th>merk</th>
            <th>type</th>
            <th>prijs</th>
            <th>foto</th>
            <th colspan="2">Actie</th>
        </tr>
        <?php foreach ($fietsen as $fiets): ?>
        <tr>
            <td><?= htmlspecialchars($fiets['id']) ?></td>
            <td><?= htmlspecialchars($fiets['merk']) ?></td>
            <td><?= htmlspecialchars($fiets['type']) ?></td>
            <td><?= htmlspecialchars($fiets['prijs']) ?></td>
            <td><?= htmlspecialchars($fiets['foto']) ?></td>
            <td>
                <form method='post' action='update.php?id=<?= $fiets['id'] ?>'>
                    <button>Wzg</button>
                </form>
            </td>
            <td>
                <form method='post' action='delete.php?id=<?= $fiets['id'] ?>'>
                    <button>Verwijder</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>