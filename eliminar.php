<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$id = $_POST['id'];

$query = "DELETE FROM productos WHERE id = $id";

pg_query($conn, $query);

header("Location: listar.php");
?>