<?php
// auteur: zhulide myumyun
// functie: hoofdindex pagina

require_once '../vendor/autoload.php';

//use CrudFietsen\Classes\Database;
use CrudFietsen\Classes\FietsCrud;

//$database = Database::getInstance();
$fietsCrud = new FietsCrud();
$fietsen = $fietsCrud->crudMain();


?>