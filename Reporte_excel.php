<?php

$conexion = new mysqli("localhost", "root", "", "inmobiliario");

if ($conexion->connect_error) {
    die("Error de conexión");
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reporte_clientes.xls");

echo "
<table border='1'>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Telefono</th>
    <th>Email</th>
    <th>Fecha Registro</th>
</tr>
";

$sql = "SELECT * FROM clientes";
$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()) {

    echo "
    <tr>
        <td>".$fila['id_cliente']."</td>
        <td>".$fila['nombre']."</td>
        <td>".$fila['telefono']."</td>
        <td>".$fila['email']."</td>
        <td>".$fila['fecha_registro']."</td>
    </tr>
    ";
}

echo "</table>";

$conexion->close();

?>