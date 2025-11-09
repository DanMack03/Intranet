<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jefatura";

// Create connection
echo "ejercicio de la carpeta pboceto04 (14)". "<br>";
echo "Proyecto para leer los usuarios autorizados de la tabla editores de la bdd jefatura". "<br>";
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT id_editor, name_editor, pswd_editor FROM editores";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
  // output data of each row
  while($row = mysqli_fetch_assoc($result)) {
    echo "id: " . $row["id_editor"]. " - usuario: " . $row["name_editor"]. " - password: " . $row["pswd_editor"]. "<br>";
  }
} else {
  echo "0 results";
}
mysqli_close($conn);
?>
