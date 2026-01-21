<?php
// auteur: zhulide myumyun
// functie: hoofdindex pagina

require_once __DIR__ . '/../vendor/autoload.php';

//use CrudFietsen\Classes\Database;
use CrudFietsen\Classes\FietsCrud;

//$database = Database::getInstance();
$fietsCrud = new FietsCrud();

if(isset($_POST['btn_ins'])) {
    $data = [
        'merk' => $_POST['merk'] ?? '',
        'type' => $_POST['type'] ?? '',
        'prijs' => $_POST['prijs'] ?? 0,
        'foto' => $_POST['foto'] ?? ''
    ];
    
    if($fietsCrud->create($data)) {
        echo "<script>alert('Fiets is toegevoegd')</script>";
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo '<script>alert("Fiets is NIET toegevoegd")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Insert Fiets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Insert Fiets</h1>
    <form method="post">
        <label for="merk">Merk:</label>
        <input type="text" id="merk" name="merk" required><br>
        
        <label for="type">Type:</label>
        <input type="text" id="type" name="type" required><br>
        
        <label for="prijs">Prijs:</label>
        <input type="number" id="prijs" name="prijs" required><br>
        
        <label for="foto">Foto:</label>
        <input type="text" id="foto" name="foto"><br>
        
        <button type="submit" name="btn_ins">Insert</button>
    </form>
    <br>
    <a href='index.php'>Home</a>
</body>
</html>