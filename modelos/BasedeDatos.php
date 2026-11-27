<?php
class BasedeDatos
{
    const servidor = "localhost";
    const usuariobd = "root";
    const clave = "";
    const nombredb = "colegio";

    public static function Conectar()
    {
        return new PDO(
            "mysql:host=" . self::servidor . ";dbname=" . self::nombredb . ";charset=utf8mb4",
            self::usuariobd,
            self::clave,
            array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
        );
    }
}