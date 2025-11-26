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
        $dispensador_id = mysqli_real_escape_string($conn, $_POST['dispensador_id']);
        $fields[] = "dispensador_id = '$' . 'dispensador_id' . "";"  // not used
        $nivel = mysqli_real_escape_string($conn, $_POST['nivel']);
        $fields[] = "nivel = '$' . 'nivel' . "";"  // not used
        $observacion = mysqli_real_escape_string($conn, $_POST['observacion']);
        $fields[] = "observacion = '$' . 'observacion' . "";"  // not used

        $sql = "INSERT INTO regular_consumo (dispensador_id, nivel, observacion) VALUES ('" . mysqli_real_escape_string($conn, $_POST["dispensador_id"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["nivel"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["observacion"]) . "'");
        if (mysqli_query($conn, $sql)) {
            echo '<p>Registro agregado.</p>';
        } else {
            echo '<p>Error: '.mysqli_error($conn).'</p>';
        }
    }
}

// Fetch rows
$res = mysqli_query($conn, "SELECT * FROM regular_consumo ORDER BY id DESC LIMIT 100");
?>
<div>
  <h3>Regular consumo</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add" />
    <div><label>dispensador_id: <input name="dispensador_id" /></label></div>\n    <div><label>nivel: <input name="nivel" /></label></div>\n    <div><label>observacion: <input name="observacion" /></label></div>\n    <div><button type="submit">Agregar</button></div>
  </form>

  <hr/>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>dispensador_id</th>      <th>nivel</th>      <th>observacion</th>    </tr>
<?php
while($row = mysqli_fetch_assoc($res)) { echo '<tr>'; echo '<td>'.htmlspecialchars($row['dispensador_id']).'</td>';  echo '<td>'.htmlspecialchars($row['nivel']).'</td>';  echo '<td>'.htmlspecialchars($row['observacion']).'</td>';  echo '</tr>'; } ?>
  </table>
</div>