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
        $inicio = mysqli_real_escape_string($conn, $_POST['inicio']);
        $fields[] = "inicio = '$' . 'inicio' . "";"  // not used
        $fin = mysqli_real_escape_string($conn, $_POST['fin']);
        $fields[] = "fin = '$' . 'fin' . "";"  // not used

        $sql = "INSERT INTO tiempo_alimentacion (dispensador_id, inicio, fin) VALUES ('" . mysqli_real_escape_string($conn, $_POST["dispensador_id"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["inicio"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["fin"]) . "'");
        if (mysqli_query($conn, $sql)) {
            echo '<p>Registro agregado.</p>';
        } else {
            echo '<p>Error: '.mysqli_error($conn).'</p>';
        }
    }
}

// Fetch rows
$res = mysqli_query($conn, "SELECT * FROM tiempo_alimentacion ORDER BY id DESC LIMIT 100");
?>
<div>
  <h3>Tiempo de alimentación</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add" />
    <div><label>dispensador_id: <input name="dispensador_id" /></label></div>\n    <div><label>inicio: <input name="inicio" /></label></div>\n    <div><label>fin: <input name="fin" /></label></div>\n    <div><button type="submit">Agregar</button></div>
  </form>

  <hr/>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>dispensador_id</th>      <th>inicio</th>      <th>fin</th>    </tr>
<?php
while($row = mysqli_fetch_assoc($res)) { echo '<tr>'; echo '<td>'.htmlspecialchars($row['dispensador_id']).'</td>';  echo '<td>'.htmlspecialchars($row['inicio']).'</td>';  echo '<td>'.htmlspecialchars($row['fin']).'</td>';  echo '</tr>'; } ?>
  </table>
</div>