<?php
// auteur: zhulide myumyun
// functie: fiets wijzigen

require_once __DIR__ . '/../vendor/autoload.php';

use CrudFietsen\Classes\Database;
use CrudFietsen\Classes\FietsCrud;

$database = Database::getInstance();
$fietsCrud = new FietsCrud($database->getConnection());

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $fiets = $fietsCrud->getById($id);
    
    if(!$fiets) {
        echo "Fiets niet gevonden<br>";
        exit;
    }
}

if(isset($_POST['btn_wzg'])) {
    $data = [
        'merk' => $_POST['merk'] ?? '',
        'type' => $_POST['type'] ?? '',
        'prijs' => $_POST['prijs'] ?? 0,
        'foto' => $_POST['foto'] ?? ''
    ];
    
    if($fietsCrud->update($id, $data)) {
        echo "<script>alert('Fiets is gewijzigd')</script>";
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo '<script>alert("Fiets is NIET gewijzigd")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Wijzig Fiets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Wijzig Fiets</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $fiets['id'] ?>">
        
        <label for="merk">Merk:</label>
        <input type="text" id="merk" name="merk" value="<?= htmlspecialchars($fiets['merk']) ?>" required><br>
        
        <label for="type">Type:</label>
        <input type="text" id="type" name="type" value="<?= htmlspecialchars($fiets['type']) ?>" required><br>
        
        <label for="prijs">Prijs:</label>
        <input type="number" id="prijs" name="prijs" value="<?= htmlspecialchars($fiets['prijs']) ?>" required><br>
        
        <label for="foto">Foto:</label>
        <input type="text" id="foto" name="foto" value="<?= htmlspecialchars($fiets['foto']) ?>"><br>
        
        <button type="submit" name="btn_wzg">Wijzig</button>
    </form>
    <br>
    <a href='index.php'>Home</a>
</body>
</html>