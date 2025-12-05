<?php
// conexion.php incluido
$con = mysqli_connect("db", "root", "root_password", "libreria");

// Verificar conexión
if (!$con) {
    die("<div class='container'><p style='color:red; text-align:center; font-weight:bold;'>Error de conexión: " . mysqli_connect_error() . "</p></div>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Libros</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
    <h1>Lista de Libros</h1>

<?php
$sql = "SELECT libro.id, libro.titulo, libro.fecha_publicacion,
               autor.nombre AS autor,
               editorial.nombre AS editorial
        FROM libro
        INNER JOIN autor ON libro.idAutor = autor.id
        INNER JOIN editorial ON libro.idEditorial = editorial.id
        ORDER BY libro.id DESC";

$resultado = mysqli_query($con, $sql);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    echo "<p style='text-align:center; font-weight:bold;'>Aún no hay libros registrados.</p>";
} else {
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Editorial</th>
            <th>Fecha de publicación</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['titulo']}</td>
                <td>{$fila['autor']}</td>
                <td>{$fila['editorial']}</td>
                <td>{$fila['fecha_publicacion']}</td>
              </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="registro.html"><button>Registrar otro libro</button></a>
</div>

</body>
</html>

<?php
mysqli_close($con);
?>
