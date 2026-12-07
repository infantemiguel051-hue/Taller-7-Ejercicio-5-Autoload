<?php

use Controller\ControllerPlataforma;
use View\VistaPlataforma; 

spl_autoload_register(function(string $class) {
$rutaArchivo = str_replace("\\", "/", $class). '.php';
$rutaArchivo = 'src/' . $rutaArchivo;
require $rutaArchivo;
});

$vista = new VistaPlataforma();
$controller = new ControllerPlataforma($vista);

$controller->inicializarDatos(); 