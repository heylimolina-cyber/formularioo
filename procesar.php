<?php

$conexion = new mysqli("localhost", "root", "", "mi_basedatos");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$codigo = $_POST['codigo'];
$tarea = $_POST['tarea'];
$docente = $_POST['docente'];
$fecha = $_POST['fecha'];
$observaciones = $_POST['observaciones'];

$sql = "INSERT INTO tareas
(codigo, tarea, docente, fecha, observaciones)

VALUES
('$codigo','$tarea','$docente','$fecha','$observaciones')";

if ($conexion->query($sql)) {
    echo "Datos guardados";
} else {
    echo "Error al guardar";
}

?>