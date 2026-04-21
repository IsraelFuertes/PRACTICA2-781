<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$id = $_GET['id'];

$query = "SELECT id, nombre, precio::text FROM productos WHERE id = $id";

$result = pg_query($conn, $query);

while ($row = pg_fetch_assoc($result)) {
    echo $row['nombre'] . " - " . $row['precio'] . "<br>";
}
?>