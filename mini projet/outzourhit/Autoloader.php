<?php

namespace App;

class Autoloader{

    public static function register()
    {
        spl_autoload_register([__CLASS__ , 'autoload']);
    }

    public static function autoload($class)
    {
        
        $fichier = str_replace("App\\", "", $class) . ".php";
     

        if(file_exists($fichier)){
            require_once $fichier;
        }
    }
}