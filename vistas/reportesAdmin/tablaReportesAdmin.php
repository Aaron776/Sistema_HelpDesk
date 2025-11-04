<?php
session_start();
include_once '../../clases/Conexion.php';

$con = new Conexion();
$conexion = $con->conectar();

$sql = "SELECT reporte.id_reporte as idReporte,reporte.id_usuario as idUsuario,concat(persona.materno,' ',persona.nombre,' ',persona.paterno) as nombrePersona, equipo.id_equipo as idEquipo,equipo.nombre as nombreEquipo,reporte.fecha as fecha,reporte.descripcion_problema as problema,reporte.estatus as estatus,reporte.solucion_problema as solucion FROM t_reportes as reporte INNER JOIN t_usuarios as usuario on reporte.id_usuario=usuario.id_usuario INNER JOIN t_persona as persona on usuario.id_persona=persona.id_persona INNER JOIN t_cat_equipo as equipo on reporte.id_equipo=equipo.id_equipo ORDER BY reporte.fecha DESC";
$respuesta = mysqli_query($conexion, $sql);

?>
<div class="d-flex justify-content-start mb-2">
    <button id="btnExportExcel" class="btn btn-success btn-sm me-2">Exportar Excel</button>
    <button id="btnExportPDF" class="btn btn-danger btn-sm">Exportar PDF</button>
</div>
<!-- Contenedor responsive para la tabla -->
<div class="table-responsive">
    <table class="table table-striped nowrap" style="width:100%" id="tablaReporteAdminDataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Persona</th>
                <th>Dispositivo</th>
                <th>Descripcion</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Solucion</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count = 1;
            while ($mostrar = mysqli_fetch_array($respuesta)) { ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo $mostrar['nombrePersona'] ?></td>
                    <td><?php echo $mostrar['nombreEquipo'] ?></td>
                    <td><?php echo $mostrar['problema'] ?></td>
                    <td>
                        <?php
                        $estatus = $mostrar['estatus'];
                        $cadenaEstatus = "<div class='alert alert-danger' role='alert'>Abierto</div>";
                        if ($estatus == 0) {
                            $cadenaEstatus = "<div class='alert alert-success' role='alert'>Cerrado</div>";
                        }
                        echo $cadenaEstatus;
                        ?>
                    </td>
                    <td><?php echo $mostrar['fecha'] ?></td>
                    <td>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregarSolucionReporte" onclick="obtenerDatosSolucion('<?php echo $mostrar['idReporte'] ?>')">
                            Solucion
                        </button>
                    </td>
                    <td>
                        <?php if($mostrar['solucion']==""){ ?>
                            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarReporteAdmin('<?php echo $mostrar['idReporte'] ?>')">Eliminar</button>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#tablaReporteAdminDataTable').DataTable({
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
                    targets: [6, 7]
                },
                {
                    responsivePriority: 3,
                    targets: [3, 4, 5]
                }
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
<script>
    // Exportar tabla a Excel usando SheetJS
    document.getElementById('btnExportExcel').addEventListener('click', function() {
        var tabla = document.getElementById('tablaReporteAdminDataTable');
        var workbook = XLSX.utils.table_to_book(tabla, { sheet: "Reportes" });
        XLSX.writeFile(workbook, "reportes.xlsx");
    });

    // Exportar tabla a PDF usando jsPDF + autoTable
    document.getElementById('btnExportPDF').addEventListener('click', function() {
        // jsPDF UMD expone window.jspdf
        var { jsPDF } = window.jspdf;
        var doc = new jsPDF('landscape', 'pt', 'a4');
        doc.setFontSize(10);
        doc.autoTable({
            html: '#tablaReporteAdminDataTable',
            startY: 20,
            styles: { fontSize: 8 },
            headStyles: { fillColor: [41, 128, 185] },
            theme: 'striped',
            didDrawPage: function (data) {
                doc.text("Reporte de reportes", data.settings.margin.left, 12);
            }
        });
        doc.save('reportes.pdf');
    });
</script>