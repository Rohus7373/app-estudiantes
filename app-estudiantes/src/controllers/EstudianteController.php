<?php
require_once("./src/models/EstudianteModel.php");
class EstudianteController{
    function index(){
        $estudiante = new EstudianteModel();
        $estudiantes = $estudiante->obtenerEstudiantes();
        include("./src/views/estudiantes/index.php");
    }

    function saludar(){
        echo"hola mundo";
    }
}