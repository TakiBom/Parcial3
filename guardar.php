<?php

require_once "config/conexion.php";


$db = (new Conexion())->conectar();



$identidad=$_POST['identidad'];
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$edad=$_POST['edad'];
$sexo=$_POST['sexo'];
$id_pais=$_POST['id_pais'];
$nacionalidad=$_POST['nacionalidad'];
$correo=$_POST['correo'];
$celular=$_POST['celular'];
$observacion=$_POST['observacion'];


$firma = hash(
"sha256",
$identidad."|".$nombre."|".$apellido."|".$correo."|".$celular
);



$sql="INSERT INTO inscriptores
(
identidad,
nombre,
apellido,
edad,
sexo,
id_pais,
nacionalidad,
correo,
celular,
observacion,
firma
)

VALUES (?,?,?,?,?,?,?,?,?,?,?)";



$stmt=$db->prepare($sql);



$stmt->execute([

$identidad,
$nombre,
$apellido,
$edad,
$sexo,
$id_pais,
$nacionalidad,
$correo,
$celular,
$observacion,
$firma

]);



$id=$db->lastInsertId();



if(isset($_POST['areas'])){


foreach($_POST['areas'] as $area){


$sql2=$db->prepare(
"INSERT INTO inscriptor_areas
(id_inscriptor,id_area)
VALUES (?,?)"
);


$sql2->execute([
$id,
$area
]);


}


}



header("Location: reporte.php");


?>