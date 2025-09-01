<?php

class Database {
    private $hostname = "localhost";
    private $database = "tienda_online";
    private $username = "root";
    private $password = "123contraseña";
    private $charset = "utf8mb3_spanish_ci";

    function conectar()
    {
        try{
        $conexion = "mysql:host=" . $this->hostname . "; dbname=" . $this->database . ";
        charset=" . $this->charset;  
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        $pdo = new PDO($conexion, $this->username, $this->password, $options);

        return $pdo;
    } catch(PDOException $e){
        echo 'Error conexion: ' . $e->getMEssage();
        exit;
    }
    }

}