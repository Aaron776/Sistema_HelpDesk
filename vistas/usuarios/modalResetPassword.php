
<!-- Modal -->
<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Resetear Contraseña</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="frmActualizarPassword" method="POST" onsubmit="return resetPassword()">
            <input type="hidden" name="idUsuarioReset" id="idUsuarioReset">
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña Nueva</label>
                <input type="password" class="form-control" id="passwordReset" name="passwordReset" required>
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