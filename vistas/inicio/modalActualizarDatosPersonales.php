
<!-- Modal -->
<div class="modal fade" id="modalActualizarDatosPersonales" tabindex="-1" aria-labelledby="modalActualizarDatosPersonalesLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalActualizarDatosPersonalesLabel">Actualizar Datos Personales</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="frmActualizarDatosPersonales" method="post" onsubmit="return actualizarDatosPersonales()">
          <div class="mb-3">
            <label for="paternoInicio" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="paternoInicio" name="paternoInicio" required>
          </div>
          <div class="mb-3">
            <label for="maternoInicio" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control" id="maternoInicio" name="maternoInicio" required>
          </div>
          <div class="mb-3">
            <label for="telefonoInicio" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefonoInicio" name="telefonoInicio" required>
          </div>
          <div class="mb-3">
            <label for="nombreInicio" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombreInicio" name="nombreInicio" required>
          </div>
          <div class="mb-3">
            <label for="correoInicio" class="form-label">Email</label>
            <input type="email" class="form-control" id="correoInicio" name="correoInicio" required>
          </div>
          <div class="mb-3">
            <label for="fechaNacInicio" class="form-label">Fecha de Nacimiento</label>
            <input type="text" class="form-control" id="fechaNacInicio" name="fechaNacInicio" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-warning">Actualizar</button>
        </form>
      </div> 
    </div>
  </div>
</div>