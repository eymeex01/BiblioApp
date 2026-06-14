<?php



define("URL", "http://".str_replace("index.php", '', $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF']));
use App\Autoloader;
use App\Core\Routeur;

require_once "Autoloader.php";

Autoloader::register();

$routeur = new Routeur();

$routeur->start();