<?php
session_start();
include "core/autoload.php";
define('ROOT_PATH', dirname(__DIR__) . '/260622_plantillaAdmin_SP/');  //'/plantilla_admin/'
$lb = new Lb();
$lb->loadModule("index");
?>