<?php
require_once("./src/controllers/EstudianteController.php");
//$controller = new EstudianteController();
//$controller->index();

if(isset($_GET)){
    $controller = $_GET["controller"];
    $action = $_GET["action"];
    $controller->$action;

}