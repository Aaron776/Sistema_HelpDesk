
<!-- Modal -->
<div class="modal fade" id="modalActualizarUsuarios" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Actualizar Usuarios</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="frmActualizarUsuario" method="POST" onsubmit="return actualizarUsuario();">
            <input type="hidden" id="idUsuario" name="idUsuario">
            <div class="row">
                <div class="col-sm-4">
                    <label for="paternou" class="form-label">Apellido Paterno</label>
                    <input type="text" class="form-control" id="paternou" name="paternou" required>
                </div>
                <div class="col-sm-4">
                    <label for="maternou" class="form-label">Apellido Materno</label>
                    <input type="text" class="form-control" id="maternou" name="maternou" required>
                </div>
                <div class="col-sm-4">
                    <label for="nombreu" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombreu" name="nombreu" required>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <label for="fechaNacimientou" class="form-label">Fecha Nacimiento</label>
                    <input type="date" class="form-control" id="fechaNacimientou" name="fechaNacimientou">
                </div>
                <div class="col-sm-4">
                    <label for="sexou" class="form-label">Sexo</label>
                    <select class="form-select" id="sexou" name="sexou" aria-label="Default select example" required>
                        <option selected>Seleccionar</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="col-sm-4">
                    <label for="telefonou" class="form-label">Telefono</label>
                    <input type="text" class="form-control" id="telefonou" name="telefonou">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <label for="correou" class="form-label">Correo</label>
                    <input type="email" class="form-control" id="correou" name="correou">
                </div>
                <div class="col-sm-4">
                    <label for="usuariou" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="usuariou" name="usuariou">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <label for="idRolu" class="form-label">Rol</label>
                    <select class="form-select" name="idRolu" id="idRolu" aria-label="Default select example" required>
                        <option selected>Seleccionar</option>
                        <option value="2">Administrador</option>
                        <option value="1">Cliente</option>
                    </select>
                </div> 
            </div>
            <div class="row">
                <label for="ubicacionu" class="form-label">Ubicación</label>
                <textarea class="form-control" id="ubicacionu" name="ubicacionu"></textarea>
            </div>
      </div>
      <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-warning">Actualizar</button>
        </form>
      </div>
    </div>
  </div>
</div>