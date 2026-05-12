<?php
include("conexion.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    $insertar = "INSERT INTO usuarios (nombre, correo, contraseña)
    VALUES('$nombre', '$correo', '$contrasena')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "Datos guardados correctamente";
    }else{
        echo "Error al guardar";
    }
}
?>