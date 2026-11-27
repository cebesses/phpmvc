<?php
require_once "controladores/estudiante.controlador.php";

class InicioControlador
{
    public function Inicio()
    {
        (new EstudianteControlador())->Inicio();
    }
}
