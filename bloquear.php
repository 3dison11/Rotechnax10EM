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
        $bloqueado = mysqli_real_escape_string($conn, $_POST['bloqueado']);
        $fields[] = "bloqueado = '$' . 'bloqueado' . "";"  // not used
        $motivo = mysqli_real_escape_string($conn, $_POST['motivo']);
        $fields[] = "motivo = '$' . 'motivo' . "";"  // not used

        $sql = "INSERT INTO bloquear (dispensador_id, bloqueado, motivo) VALUES ('" . mysqli_real_escape_string($conn, $_POST["dispensador_id"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["bloqueado"]) . "'", '" . mysqli_real_escape_string($conn, $_POST["motivo"]) . "'");
        if (mysqli_query($conn, $sql)) {
            echo '<p>Registro agregado.</p>';
        } else {
            echo '<p>Error: '.mysqli_error($conn).'</p>';
        }
    }
}

// Fetch rows
$res = mysqli_query($conn, "SELECT * FROM bloquear ORDER BY id DESC LIMIT 100");
?>
<div>
  <h3>Bloquear dispensadores</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add" />
    <div><label>dispensador_id: <input name="dispensador_id" /></label></div>\n    <div><label>bloqueado: <input name="bloqueado" /></label></div>\n    <div><label>motivo: <input name="motivo" /></label></div>\n    <div><button type="submit">Agregar</button></div>
  </form>

  <hr/>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>dispensador_id</th>      <th>bloqueado</th>      <th>motivo</th>    </tr>
<?php
while($row = mysqli_fetch_assoc($res)) { echo '<tr>'; echo '<td>'.htmlspecialchars($row['dispensador_id']).'</td>';  echo '<td>'.htmlspecialchars($row['bloqueado']).'</td>';  echo '<td>'.htmlspecialchars($row['motivo']).'</td>';  echo '</tr>'; } ?>
  </table>
</div>