<!-- Modal -->
<div class="modal fade" id="modalAgregarSolucionReporte" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Escribe la Solucion</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="frmAgregarSolucionReporte" method="POST" onsubmit="return agregarSolucionReporte();">
          <input type="hidden" name="idReporte" id="idReporte">
          <label for="solucion" class="form-label">Solucion:</label>
          <input type="text" class="form-control" id="solucion" name="solucion" required>

          <label for="estatus" class="form-label mt-3">Estatus:</label>
          <select class="form-select" id="estatus" name="estatus" required>
            <option value="1">Abierto</option>
            <option value="0">Cerrado</option>
          </select>
      </div>
      <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-success">Agregar</button>
        </form>
      </div>
    </div>
  </div>
</div>