<?php
$conn = pg_connect("host=localhost dbname=tarea_sqli user=postgres password=postgres");

$result = pg_query($conn, "SELECT * FROM productos");

while ($row = pg_fetch_assoc($result)) {
?>
<form action="eliminar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <?= $row['nombre'] ?>
    <button>Eliminar</button>
</form>
<?php
}
?>