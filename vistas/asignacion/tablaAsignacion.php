<?php
include_once '../../clases/Conexion.php';

$con = new Conexion();
$conexion = $con->conectar();

$sql = "SELECT persona.id_persona as idPersona, CONCAT(persona.paterno,' ',persona.materno,' ',persona.nombre) as nombrePersona,equipo.id_equipo as idEquipo,equipo.nombre as nombreEquipo,asignacion.id_asignacion as idAsignacion,asignacion.marca as marca,asignacion.modelo as modelo,asignacion.color as color,asignacion.descripcion as descripcion,asignacion.memoria as memoria,asignacion.disco_duro as discoDuro,asignacion.procesador as procesador FROM t_asignacion as asignacion INNER JOIN t_persona as persona ON asignacion.id_persona=persona.id_persona INNER JOIN t_cat_equipo as equipo ON asignacion.id_equipo=equipo.id_equipo";
$respuesta = mysqli_query($conexion, $sql);

?>

<!-- Contenedor responsive para la tabla -->
<div class="table-responsive">
    <table class=" table table-striped nowrap" style="width:100%" id="tablaAsignacionDataTable">
        <thead>
            <tr>
                <th>Persona</th>
                <th>Equipo</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Color</th>
                <th>Descripcion</th>
                <th>Memoria</th>
                <th>Disco Duro</th>
                <th>Procesador</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($mostrar = mysqli_fetch_array($respuesta)) { ?>
                <tr>
                    <td><?php echo $mostrar['nombrePersona'] ?></td>
                    <td><?php echo $mostrar['nombreEquipo'] ?></td>
                    <td><?php echo $mostrar['marca'] ?></td>
                    <td><?php echo $mostrar['modelo'] ?></td>
                    <td><?php echo $mostrar['color'] ?></td>
                    <td><?php echo $mostrar['descripcion'] ?></td>
                    <td><?php echo $mostrar['memoria'] ?></td>
                    <td><?php echo $mostrar['discoDuro'] ?></td>
                    <td><?php echo $mostrar['procesador'] ?></td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarAsignacion('<?php echo $mostrar['idAsignacion'] ?>')">Eliminar</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#tablaAsignacionDataTable').DataTable({
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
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
                "decimal": "",
                "emptyTable": "No hay datos disponibles",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "No se encontraron registros coincidentes",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                },
                "aria": {
                    "sortAscending": ": activar para ordenar columna ascendente",
                    "sortDescending": ": activar para ordenar columna descendente"
                },
                "buttons": {
                    "copy": "Copiar",
                    "colvis": "Visibilidad"
                }
            },
            columnDefs: [{
                    responsivePriority: 1,
                    targets: [0, 1, 2]
                },
                {
                    responsivePriority: 2,
                    targets: [7, 9]
                },
                {
                    responsivePriority: 3,
                    targets: [3, 4, 5, 6]
                },
                {
                    responsivePriority: 10001,
                    targets: [8]
                } // botón Eliminar
            ],
            autoWidth: false,
            paging: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "Todos"]
            ],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>'
        });
    });
</script>