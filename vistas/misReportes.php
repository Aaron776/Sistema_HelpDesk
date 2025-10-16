<?php 
include_once 'header.php'; 

if(isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] == 1){
  include_once '../clases/Conexion.php';

  $con=new Conexion();
  $conexion=$con->conectar();
?>
  <!-- Page Content -->
  <div class="container">
    <div class="card border-0 shadow my-5">
      <div class="card-body p-5">
        <h1 class="fw-light">Reportes de Cliente</h1>
        <p class="lead">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearReporte">
            Crear Reporte
          </button>
          <hr>
          <div id="tablaReporteClienteLoad"></div>
        </p>
      </div>
    </div>
  </div>
  
  <?php 
include_once 'reportesCliente/modalCrearReporte.php';
include_once 'footer.php'; 
?>

<script src="../public/js/reportesCliente/reportesCliente.js"></script>

<?php 
} else{
  header('Location: ../index.php');
}
?>