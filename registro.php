<?php
include("conexion.php");

// Recibimos los datos del formulario
$titulo = $_POST['titulo'];
$fecha = $_POST['fecha_publicacion'];
$autor = $_POST['autor'];
$editorial = $_POST['editorial'];

// Validación básica
if (empty($titulo) || empty($fecha) || empty($autor) || empty($editorial)) {
    echo "<div class='container'>";
    echo "<h1>Error</h1>";
    echo "<p style='text-align:center;color:red;font-weight:bold;'>Faltan campos por llenar. No se pudo registrar el libro.</p>";
    echo "<a href='registro.html'><button>Volver</button></a>";
    echo "</div>";
    exit;
}

// Insertamos el autor y editorial en sus tablas si no existen
// Primero verificamos si el autor ya existe
$resAutor = mysqli_query($con, "SELECT id FROM autor WHERE nombre = '$autor'");
if(mysqli_num_rows($resAutor) > 0){
    $rowAutor = mysqli_fetch_assoc($resAutor);
    $idAutor = $rowAutor['id'];
} else {
    mysqli_query($con, "INSERT INTO autor (nombre) VALUES ('$autor')");
    $idAutor = mysqli_insert_id($con);
}

// Lo mismo para editorial
$resEditorial = mysqli_query($con, "SELECT id FROM editorial WHERE nombre = '$editorial'");
if(mysqli_num_rows($resEditorial) > 0){
    $rowEditorial = mysqli_fetch_assoc($resEditorial);
    $idEditorial = $rowEditorial['id'];
} else {
    mysqli_query($con, "INSERT INTO editorial (nombre) VALUES ('$editorial')");
    $idEditorial = mysqli_insert_id($con);
}

// Insertamos el libro
$sql = "INSERT INTO libro (idEditorial, idAutor, titulo, fecha_publicacion)
        VALUES ($idEditorial, $idAutor, '$titulo', '$fecha')";

if(mysqli_query($con, $sql)){
    echo "<div class='container'>";
    echo "<h1>Registro Exitoso</h1>";
    echo "<p style='text-align:center;'>El libro fue registrado correctamente.</p>";
    echo "<a href='registro.html'><button>Registrar otro libro</button></a> ";
    echo "<a href='consulta.php'><button>Ver libros</button></a>";
    echo "</div>";
} else {
    echo "Error al registrar: " . mysqli_error($con);
}

?>
