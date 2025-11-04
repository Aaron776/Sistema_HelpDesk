<?php
session_start();
?>
<!doctype html>
<html lang="es">

<head>
  <title>Help-Desk</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- Estilos personalizados -->
  <link href="../public/css/plantilla.css" rel="stylesheet">

  <!-- DataTables Responsive CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

  <!-- DataTables CSS con Bootstrap 4/5 -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

  <link rel="stylesheet" href="../public/fontawesome/css/all.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">


</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light static-top mb-5 shadow">
    <div class="container">
      <a class="navbar-brand" href="#">Help Desk</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item active">
            <a class="nav-link" href="inicio.php">Inicio</a>
          </li>
          <?php if ($_SESSION['usuario']['rol'] == 1) { ?>
            <li class="nav-item">
              <a class="nav-link" href="misDispositivos.php">Mis Dispositivos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="misReportes.php">Reportes de Soporte</a>
            </li>
          <?php } ?>
          <?php if ($_SESSION['usuario']['rol'] == 2) { ?>
            <li class="nav-item">
              <a class="nav-link" href="usuarios.php">Usuarios</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="asignacion.php">Asignación</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="reportes.php">Reportes</a>
            </li>
          <?php } ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Usuario: <?php echo $_SESSION['usuario']['nombre']; ?>
            </a>
            <ul class="dropdown-menu">
              <li><a type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalActualizarDatosPersonales" onclick="return obtenerDatosPersonalesInicio('<?php echo $_SESSION['usuario']['id']?>')">Editar Datos</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="../procesos/usuarios/login/salir.php">Salir</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <?php include_once 'inicio/modalActualizarDatosPersonales.php'; ?>



  