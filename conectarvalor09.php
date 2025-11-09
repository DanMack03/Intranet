<html>
<head>
<meta charset="utf-8">
<title>conectar valor 09</title>
</head> 
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "academia";

$valorP01 = $_POST['valor01'];
$valorP02 = $_POST['valor02'];

// Establecer la conexión (conectar09)
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Verificar la conexión
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$sql = "INSERT INTO cursos (name_curso, name_docente)
VALUES ('".$valorP01."', '".$valorP02."')";

if (mysqli_query($conn, $sql)) {
  echo "Nuevo registro insertado exitosamente"."<br>";
} else {
  echo "Sucedió un error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
<body>
<br><a href="form09leer.html" target="_self" name="salir">Añadir Otro Más</a>
<br><a href="formulario2702.html" target="_self" name="salir">Salir</a>
</body>
</html>
