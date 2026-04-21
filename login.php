<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM usuarios WHERE username = '$username' AND password = '$password'";

$result = pg_query($conn, $query);

if (pg_num_rows($result) > 0) {
    echo "Bienvenido";
} else {
    echo "Error";
}
?>