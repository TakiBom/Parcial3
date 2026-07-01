<?php

require_once "vendor/autoload.php";

require_once "config/conexion.php";


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



$db=(new Conexion())->conectar();



$data=$db->query(
"SELECT * FROM inscriptores"
)->fetchAll(PDO::FETCH_ASSOC);



$documento=new Spreadsheet();


$hoja=$documento->getActiveSheet();



$hoja->fromArray(

[
"ID",
"Identidad",
"Nombre",
"Apellido",
"Edad",
"Correo"
],

null,

"A1"

);



$fila=2;


foreach($data as $d){


$hoja->setCellValue(
"A".$fila,
$d['id_inscriptor']
);


$hoja->setCellValue(
"B".$fila,
$d['identidad']
);


$hoja->setCellValue(
"C".$fila,
$d['nombre']
);


$hoja->setCellValue(
"D".$fila,
$d['apellido']
);


$hoja->setCellValue(
"E".$fila,
$d['edad']
);


$hoja->setCellValue(
"F".$fila,
$d['correo']
);



$fila++;


}



$writer=new Xlsx($documento);



header(
"Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
);


header(
"Content-Disposition: attachment; filename=reporte.xlsx"
);



$writer->save("php://output");


?>