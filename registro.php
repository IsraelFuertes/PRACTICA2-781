<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO usuarios_app (nombre, email, password, rol)
VALUES ('$nombre', '$email', '$password', 'usuario')";

pg_query($conn, $query);

echo "Registrado";
?>