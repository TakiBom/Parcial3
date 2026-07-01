<?php

require_once "config/conexion.php";


$db=(new Conexion())->conectar();



$sql="
SELECT 
i.*,
p.nombre_pais,
GROUP_CONCAT(a.nombre_area) temas

FROM inscriptores i

INNER JOIN paises p
ON i.id_pais=p.id_pais

LEFT JOIN inscriptor_areas ia
ON i.id_inscriptor=ia.id_inscriptor

LEFT JOIN areas_interes a
ON ia.id_area=a.id_area

GROUP BY i.id_inscriptor
";



$datos=$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);


?>


<html>


<head>

<link rel="stylesheet" href="css/estilo.css">

</head>


<body>


<h1>Reporte</h1>


<a href="index.php">Nuevo</a>

<a href="exportar_excel.php">
Excel
</a>



<table>


<tr>

<th>Estado</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Correo</th>
<th>Celular</th>
<th>Temas</th>

</tr>



<?php foreach($datos as $d){ ?>


<tr>


<td class="verde">
Validado
</td>


<td>
<?= $d['nombre'] ?>
</td>


<td>
<?= $d['apellido'] ?>
</td>


<td>
<?= $d['correo'] ?>
</td>


<td>
<?= $d['celular'] ?>
</td>


<td>
<?= $d['temas'] ?>
</td>



</tr>


<?php } ?>


</table>


</body>


</html>