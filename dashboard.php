<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel Rotecnax10</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #e3f2fd, #f1f8e9);
      color: #85f78aff;
    }
    header {
      background-color: #04bd0dff;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    header h1 {
      margin: 0;
      font-size: 22px;
    }
    header img {
      height: 60px;
      border-radius: 10px;
    }
    nav {
      background: #202eacff;
      padding: 10px;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 15px;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 15px;
      border-radius: 5px;
      transition: background 0.3s;
    }
    nav a:hover {
      background: #1976D2;
    }
    main {
      padding: 30px;
      text-align: center;
    }
    h2 {
      color: #2e7d32;
      margin-bottom: 10px;
    }
    p {
      color: #555;
      font-size: 16px;
    }

    /* Galería */
    .galeria {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 30px;
    }
    .galeria img {
      width: 250px;
      height: 160px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.3);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .galeria img:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 12px rgba(0,0,0,0.4);
    }

    footer {
      background: #333;
      color: white;
      text-align: center;
      padding: 10px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Bienvenido a Rotecnax10, <?php echo htmlspecialchars($usuario); ?> 👋</h1>
    <img src="IMG/login1.jpeg" alt="Logo Rotecnax10">
  </header>

  <nav>
    <a href="consumo.php">📊 Consumo</a>
    <a href="notificaciones.php">🔔 Notificaciones</a>
    <a href="inventario.php">📦 Inventario</a>
    <a href="solicitudes.php">📑 Solicitudes</a>
    <a href="configuracion.php">⚙ Configuración</a>
    <a href="logout.php">🚪 Cerrar sesión</a>
  </nav>

  <main>
    <h2>Rotecnax10</h2>
    <p>Explora las funcionalidades del sistema de gestión Rotecnax10.</p>

    <div class="galeria">
      <img src="IMG/cerdo1.jpg" alt="Cerdos alimentándose">
      <img src="IMG/granja2.jpg" alt="Granja Rotecnax10">
      <img src="IMG/cilos.gr.jpg" alt="Silos de alimento">
      <img src="IMG/sistema1.jpg" alt="Sistema de alimentación">
      <img src="IMG/producion.jpg" alt="Producción porcina">
      <img src="IMG/dispen.1.jpg" alt="Control de inventario">
    </div>
  </main>

  <footer>
    © 2025 Sistema Rotecnax10 | Desarrollado para gestión de alimentación y producción
  </footer>
</body>
</html>