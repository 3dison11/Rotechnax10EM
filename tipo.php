<?php
include('includes/conexion.php');
session_start();

// Basic auth check (redirect-like behavior to avoid showing to not logged users)
if (!isset($_SESSION['usuario'])) {
    echo '<p>Acceso denegado. Inicia sesión.</p>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        // Build insert from POST
        $fields = array();
        $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
        $fields[] = "nombre = '$' . 'nombre' . "";"  // not used
        $descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']);
        $fields[] = "descripcion = '$' . 'descripcion' . "";"  // not used

        $sql = "INSERT INTO tipo_concentrado (nombre, descripcion) VALUES ('" . mysqli_real_escape_string($conn, $_POST["nombre"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["descripcion"]) . "'");
        if (mysqli_query($conn, $sql)) {
            echo '<p>Registro agregado.</p>';
        } else {
            echo '<p>Error: '.mysqli_error($conn).'</p>';
        }
    }
}

// Fetch rows
$res = mysqli_query($conn, "SELECT * FROM tipo_concentrado ORDER BY id DESC LIMIT 100");
?>
<div>
  <h3>Tipo concentrado</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add" />
    <div><label>nombre: <input name="nombre" /></label></div>\n    <div><label>descripcion: <input name="descripcion" /></label></div>\n    <div><button type="submit">Agregar</button></div>
  </form>

  <hr/>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>nombre</th>      <th>descripcion</th>    </tr>
<?php
while($row = mysqli_fetch_assoc($res)) { echo '<tr>'; echo '<td>'.htmlspecialchars($row['nombre']).'</td>';  echo '<td>'.htmlspecialchars($row['descripcion']).'</td>';  echo '</tr>'; } ?>
  </table>
</div>