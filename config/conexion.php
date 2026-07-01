<?php

class Conexion
{

private $host = "localhost";
private $bd = "parcial_itech";
private $usuario = "root";
private $clave = "";


public function conectar()
{

try {

$conexion = new PDO(
"mysql:host=".$this->host.";dbname=".$this->bd.";charset=utf8",
$this->usuario,
$this->clave
);


$conexion->setAttribute(
PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION
);


return $conexion;


} catch(PDOException $e){

die("Error conexion: ".$e->getMessage());

}

}

}

?>