<!-- Modal -->
<div class="modal fade" id="modalCrearReporte" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Agregar Reporte</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="frmNuevoReporte" method="POST" onsubmit="return agregarNuevoReporte();">
                    <label for="idEquipo" class="form-label">Mis Dispositivos:</label>
                    <?php
                    $idUsuario = $_SESSION['usuario']['id'];
                    $sql = "
                            SELECT 
                                asignacion.id_asignacion AS idAsignacion,
                                equipo.id_equipo AS idEquipo,
                                equipo.nombre AS nombreEquipo
                            FROM t_asignacion AS asignacion
                            INNER JOIN t_cat_equipo AS equipo 
                                ON asignacion.id_equipo = equipo.id_equipo
                            WHERE asignacion.id_persona = (
                                SELECT id_persona FROM t_usuarios WHERE id_usuario = $idUsuario
                            )";
                    $respuesta = mysqli_query($conexion, $sql);
                    ?>

                    <select class="form-select" id="idEquipo" name="idEquipo" aria-label="Default select example" required>
                        <option value="">Seleccionar</option>
                        <?php while ($mostrar = mysqli_fetch_array($respuesta)) {?>
                            <option value="<?php echo $mostrar['idEquipo']; ?>"><?php echo $mostrar['nombreEquipo']; ?></option>
                        <?php } ?>

                    </select>
                    <label for="problema" class="form-label">Problema</label>
                    <textarea class="form-control" id="problema" name="problema"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Agregar Reporte</button>
                </form>
            </div>
        </div>
    </div>
</div>