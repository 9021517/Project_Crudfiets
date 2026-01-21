<?php
// auteur: zhulide myumyun
// functie: fiets verwijderen

require_once __DIR__ . '/../vendor/autoload.php';

use CrudFietsen\Classes\Database;
use CrudFietsen\Classes\FietsCrud;

$database = Database::getInstance();
$fietsCrud = new FietsCrud($database->getConnection());

if(isset($_GET['id'])) {
    if($fietsCrud->delete($_GET['id'])) {
        echo '<script>alert("Fietscode: ' . $_GET['id'] . ' is verwijderd")</script>';
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo '<script>alert("Fiets is NIET verwijderd")</script>';
    }
}
?>