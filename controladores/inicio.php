<?php

class InicioControlador {    
        
    public function Inicio() 
    {  
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

    require_once __DIR__ . "/../vistas/inicio/encabezado.php";
    require_once __DIR__ . "/../vistas/inicio/principal.php";
    require_once __DIR__ . "/../vistas/inicio/pie.php";        
    }
}