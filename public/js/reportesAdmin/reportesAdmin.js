$(document).ready(function () {
    $("#tablaReporteAdminLoad").load("reportesAdmin/tablaReportesAdmin.php", function (response, status, xhr) {
        if (status == "error") {
            console.log("Error al cargar la tabla: " + xhr.status + " " + xhr.statusText);
        } else {
            console.log("Tabla cargada correctamente");
        }
    }); 
})

function eliminarReporteAdmin(idReporte) {
    Swal.fire({
        title: '¿Desea eliminar el reporte?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, eliminar',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "../procesos/reportesAdmin/eliminarReporteAdmin.php",
                method: "POST",
                data: 'idReporte=' + idReporte,
                success: function (respuesta) {
                    response = respuesta.trim();
                    if (response == 1) {
                        $("#tablaReporteAdminLoad").load("reportesAdmin/reporteAdmin.php", function (response, status, xhr) { });
                        Swal.fire({
                            icon: 'success',
                            title: 'Reporte eliminado correctamente',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Error al eliminar reporte ' + response,
                        })
                    }
                }
            });
        }
    })
    return false;
}

function agregarSolucionReporte($idReporte){
    
    return false;
}