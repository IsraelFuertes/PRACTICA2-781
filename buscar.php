<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$q = $_GET['q'];

$query = "SELECT * FROM productos WHERE nombre LIKE '%$q%'";

$result = pg_query($conn, $query);

while ($row = pg_fetch_assoc($result)) {
    echo $row['nombre'] . "<br>";
}
?>