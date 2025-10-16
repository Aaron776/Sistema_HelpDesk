<!-- Modal -->
<div class="modal fade" id="modalAsignarEquipo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Asignar Equipos</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="frmAsignaEquipo" method="POST" onsubmit="return asignarEquipo();">
                    <div class="row">
                        <div class="col-sm-6">
                            <label class="form-label">Nombre de Persona:</label>
                            <?php
                                $sql="SELECT CONCAT(persona.nombre,' ',persona.paterno,' ',persona.materno) as nombrePersona,persona.id_persona AS id_persona FROM t_persona AS persona INNER JOIN t_usuarios AS usuarios ON persona.id_persona=usuarios.id_persona WHERE usuarios.id_rol=1 ORDER BY persona.paterno ASC ";
                                $resultado=mysqli_query($conexion,$sql);
                            ?>
                            <select class="form-select" id="persona" name="idPersona" aria-label="Default select example" required>
                                <option>Seleccionar</option>
                                <?php
                                    while($mostrar=mysqli_fetch_array($resultado)){
                                        echo '<option value="'.$mostrar['id_persona'].'">'.$mostrar['nombrePersona'].'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Tipo de Equipo:</label>
                            <?php
                                $sql="SELECT id_equipo,nombre FROM t_cat_equipo ORDER BY nombre ASC";
                                $resultado=mysqli_query($conexion,$sql);
                            ?>
                            <select class="form-select" id="idEquipo" name="idEquipo" aria-label="Default select example" required>
                                <option>Seleccionar</option>
                                <?php
                                    while($mostrar=mysqli_fetch_array($resultado)){
                                        echo '<option value="'.$mostrar['id_equipo'].'">'.$mostrar['nombre'].'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label for="marca" class="form-label">Marca:</label>
                            <input type="text" class="form-control" id="marca" name="marca">
                        </div>
                        <div class="col-sm-4">
                            <label for="modelo" class="form-label">Modelo:</label>
                            <input type="text" class="form-control" id="modelo" name="modelo">
                        </div>
                        <div class="col-sm-4">
                            <label for="color" class="form-label">Color:</label>
                            <input type="text" class="form-control" id="color" name="color">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <label for="descripcion" class="form-label">Descripcion:</label>
                            <textarea class="form-control" id="descripcion" name="descripcion"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label for="memoria" class="form-label">Memoria:</label>
                            <input type="text" class="form-control" id="memoria" name="memoria">
                        </div>
                        <div class="col-sm-4">
                            <label for="discoDuro" class="form-label">Disco Duro:</label>
                            <input type="text" class="form-control" id="discoDuro" name="discoDuro">
                        </div>
                        <div class="col-sm-4">
                            <label for="procesador" class="form-label">Procesador:</label>
                            <input type="text" class="form-control" id="procesador" name="procesador">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Asignar</button>
            </div>
            </form>
        </div>
    </div>
</div>