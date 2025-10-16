<?php
include_once '../../clases/Conexion.php';

$con=new Conexion();
$conexion=$con->conectar();

$sql="SELECT usuarios.id_usuario AS idUsuario,usuarios.usuario AS nombreUsuario,roles.nombre AS rol,usuarios.id_rol AS idRol,usuarios.ubicacion as ubicacion,usuarios.activo as estatus,usuarios.id_persona as idPersona,persona.nombre as nombrePersona,persona.paterno as paterno,persona.materno as materno,persona.fecha_nacimiento as fechaNacimiento,persona.sexo as sexo,persona.correo as correo,persona.telefono as telefono from t_usuarios as usuarios inner join t_cat_roles as roles on usuarios.id_rol=roles.id_rol inner join t_persona as persona on usuarios.id_persona=persona.id_persona";
$respuesta=mysqli_query($conexion,$sql);

?>

<!-- Contenedor responsive para la tabla -->
<div class="table-responsive">
    <table class="table table-striped table-bordered" style="width:100%" id="tablaUsuariosDataTable">
        <thead>
            <tr>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Telefono</th>
                <th>Correo</th>
                <th>Usuario</th>
                <th>Ubicacion</th>
                <th>Reset Password</th>
                <th>Cambiar Rol</th>
                <th>Activar</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($mostrar=mysqli_fetch_array($respuesta)){ ?>
            <tr>
                <td><?php echo $mostrar['paterno'] ?></td>
                <td><?php echo $mostrar['materno'] ?></td>
                <td><?php echo $mostrar['nombrePersona'] ?></td>
                <td><?php echo $mostrar['fechaNacimiento'] ?></td>
                <td><?php echo $mostrar['sexo'] ?></td>
                <td><?php echo $mostrar['telefono'] ?></td>
                <td><?php echo $mostrar['correo'] ?></td>
                <td><?php echo $mostrar['nombreUsuario'] ?></td>
                <td><?php echo $mostrar['ubicacion'] ?></td>
                <td>
                    <button type="button" class="btn btn-success btn-sm">Cambiar Contraseña</button>
                </td>
                <td>
                    <button type="button" class="btn btn-primary btn-sm">Cambiar Rol</button>
                </td>
                <td>
                  <?php if($mostrar['estatus']==1){ ?>
                    <button type="button" class="btn btn-info btn-sm">Activo</button>
                  <?php }else{ ?>
                    <button type="button" class="btn btn-danger btn-sm">Inactivo</button>
                  <?php } ?>
                </td>
                <td>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#modalActualizarUsuarios" class="btn btn-warning btn-sm" onclick="obtenerDatosUsuario('<?php echo $mostrar['idUsuario'] ?>')">Editar</button>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm">Eliminar</button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#tablaUsuariosDataTable').DataTable({
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function (row) {
                        var data = row.data();
                        return 'Detalles: ' + data[2] + ' ' + data[0] + ' ' + data[1];
                    }
                }),
                renderer: $.fn.dataTable.Responsive.renderer.tableAll({
                    tableClass: 'table'
                })
            }
        },
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        },
        columnDefs: [
            {
                responsivePriority: 1,
                targets: [0, 1, 2] // Columnas más importantes
            },
            {
                responsivePriority: 2,
                targets: [7, 9, 10] // Columnas de importancia media
            },
            {
                responsivePriority: 3,
                targets: [3, 4, 5, 6] // Columnas menos importantes
            },
            {
                responsivePriority: 10001,
                targets: [8, 11, 12] // Botones - baja prioridad
            }
        ],
        autoWidth: false,
        paging: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>'
    });
});
</script>