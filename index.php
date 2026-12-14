<?php 
session_start();

require_once 'config.php';
require_once 'modelo/modelo.php';
require_once 'controlador/controlador.php';

$app = new Controlador();
$app->iniciar();
 ?>