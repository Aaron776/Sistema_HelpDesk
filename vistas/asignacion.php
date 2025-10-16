<?php 
include_once 'header.php'; 


if(isset($_SESSION['usuario'])  && $_SESSION['usuario']['rol'] == 2){
  include_once '../clases/Conexion.php';

  $con=new Conexion();
  $conexion=$con->conectar();
?>

<?php include_once 'header.php'; ?>
  <!-- Page Content -->
  <div class="container">
    <div class="card border-0 shadow my-5">
      <div class="card-body p-5">
        <h1 class="fw-light">Asignacion de Equipos</h1>
        <p class="lead">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAsignarEquipo">
            Asignar Equipo
          </button>
          <hr>
          <div id="tablaAsignacionesLoad"></div>
        </p>
      </div>
    </div>
  </div>

  <?php
  include_once 'asignacion/modalAsignar.php';
  include_once 'footer.php';
  ?>
<script src="../public/js/asignacion/asignacion.js"></script>

<?php } else {
  header('Location: ../index.php');
}
?>