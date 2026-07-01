<?php

require_once "config/conexion.php";

$db = (new Conexion())->conectar();


$paises = $db->query(
"SELECT * FROM paises"
)->fetchAll(PDO::FETCH_ASSOC);


$areas = $db->query(
"SELECT * FROM areas_interes"
)->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html>

<head>

<title>FORMULARIO</title>

<link rel="stylesheet" href="css/estilo.css">

</head>


<body>


<div class="contenedor">


<h1>FORMULARIO</h1>


<form action="guardar.php" method="POST">


<input 
type="text"
name="identidad"
placeholder="Documento de identidad"
required>


<input 
type="text"
name="nombre"
placeholder="Nombre"
required>


<input 
type="text"
name="apellido"
placeholder="Apellido"
required>


<input 
type="number"
name="edad"
placeholder="Edad"
required>



<select name="sexo">

<option value="Masculino">
Masculino
</option>

<option value="Femenino">
Femenino
</option>

</select>



<select name="id_pais">


<option>
Seleccione país
</option>


<?php foreach($paises as $p){ ?>


<option value="<?= $p['id_pais'] ?>">

<?= $p['nombre_pais'] ?>

</option>


<?php } ?>


</select>



<input 
type="text"
name="nacionalidad"
placeholder="Nacionalidad">



<input 
type="email"
name="correo"
placeholder="Correo">



<input 
type="text"
name="celular"
placeholder="Celular">





<h3>Temas tecnológicos de interés</h3>


<div class="temas">


<?php foreach($areas as $a){ ?>


<label>


<input 
type="checkbox"
name="areas[]"
value="<?= $a['id_area'] ?>">


<?= $a['nombre_area'] ?>


</label>


<?php } ?>


</div>





<textarea 
name="observacion"
placeholder="Observaciones">
</textarea>




<button type="submit">

Guardar inscripción

</button>


</form>



<a class="btn-reporte" href="reporte.php">
Ver reporte
</a>


</div>



<footer>

© iTECH

</footer>


</body>

</html>