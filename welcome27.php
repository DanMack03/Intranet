<html>
<head>
<meta charset="utf-8">
<title>welcome 27</title>
</head>  
<body>
<div style="text-align: center;">
<h2>Bienvenida a la Intranet del Centro</h2>
<h5>(versión 27)</h5>
</div>
<div>
<?php
$login = $_POST['name_log']; 
$logpswd = $_POST['pswd_log'];
?>
</div>
Sea usted bienvenido, <?php echo $login; ?><br>
Su contraseña es: <?php echo $logpswd; ?></br>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jefatura";
 
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
 
$sql = "SELECT name_editor, pswd_editor FROM editores
WHERE name_editor = '".$login."' AND pswd_editor ='".$logpswd."'";
 
$result = mysqli_query($conn, $sql);
 
if (mysqli_num_rows($result) > 0) {
  // output data of each row
  while($row = mysqli_fetch_assoc($result)) {
// mostrar sólo el único especificado en el formulario de login
    echo " Usuario: " . $row["name_editor"]. " - password: " . $row["pswd_editor"]. "<br>";
    echo "¡Encontrado!"."<br>";
    $autorzdo = 3;
    }
} else {
  echo "No se encuentra autorizado. Intente volver a introducir sus datos.";
$autorzdo = 0;
}
 
//destinos de salto
$prosigue = array("index.html","conectar13.php","conectar14.php","formulario2702.html"); 
 
mysqli_close($conn);
?>
<!-- si no resultó autorizado, será redirigido al inicio -->
<?php
if ($autorzdo == 0){echo "<br> Deberá salir aquí";
  echo "<br> La autorización no es correcta." . "<br>" . $p=0;
  } else {
  $p=3;
    }
?>
 
<div>
<br>
<button onclick="window.location.href='<?php echo $prosigue[$p];?>';">Siguiente...</button>
<hr style="height:6px;border-width:0;border-color:red;background-color:red">
<p>El dato para continuar con el botón "Siguiente" se muestra a continuación:</p>
<p id="GoToDestino"></p>
<script type="text/javascript">
  var destino = "<?php echo $prosigue[$p]; ?>";
  function myDestino(destino) {
  return destino;
  }
  document.getElementById("GoToDestino").innerHTML = myDestino(destino);
</script>
</div>
</body>
</html>
