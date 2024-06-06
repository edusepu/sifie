<?php
    class Conexion{
        public static function Conectar() {
            if (!defined('servidor')) define('servidor', 'db');
            if (!defined('nombre_bd')) define('nombre_bd', 'guardia');
         //   if (!defined('usuario')) define('usuario', 'root');
         //   if (!defined('password')) define('password', '');
            if (!defined('usuario')) define('usuario', 'root');
            if (!defined('password')) define('password', 'B4rr0t4r4n');

            $opciones = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');
           // dd("mysql:host=".servidor."; dbname=".nombre_bd, usuario, password, $opciones);
            try{
                $conexion = new PDO("mysql:host=".servidor."; dbname=".nombre_bd, usuario, password, $opciones);
                return $conexion;
            }catch (Exception $e){
                die("El error de Conexión es: ". $e->getMessage());
            }
        }
    }
