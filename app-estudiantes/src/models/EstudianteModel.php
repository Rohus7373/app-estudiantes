<?php
require_once("./src/config/Config.php");
require_once("./src/clases/Estudiante.php");
class EstudianteModel{
    function obtenerEstudiantes(){
        $sql = "SELECT * FROM estudiantes";
        $stm = Config::conectar()->prepare($sql);
        $stm->execute();
        return $stm->fetchALL(PDO::FETCH_CLASS,"Estudiante");
    }
}