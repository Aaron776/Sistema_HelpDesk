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

function obtenerDatosSolucion(idReporte) {
    $.ajax({
                url: "../procesos/reportesAdmin/obtenerSolucion.php",
                method: "POST",
                data: 'idReporte=' + idReporte,
                success: function (respuesta) {
                    console.log("Respuesta del servidor:", respuesta); // 👀 debug
                    respuesta=jQuery.parseJSON(respuesta);
                     $("#idReporte").val(respuesta["idReporte"]);
                     $("#solucion").val(respuesta["solucion"]);
                     $("#estatus").val(respuesta["estatus"]);
                     
                }
            });
        return false
}

function agregarSolucionReporte() {
    $.ajax({
                url: "../procesos/reportesAdmin/actualizarSolucion.php",
                method: "POST",
                data: $('#frmAgregarSolucionReporte').serialize(),
                success: function (respuesta) {
                    console.log("Respuesta del servidor:", respuesta); // 👀 debug
                    respuesta=respuesta.trim();
                    if(respuesta==1){
                        Swal.fire({
                            icon: 'success',
                            title: 'Solucion agregada correctamente',
                            showConfirmButton: false,
                            timer: 1500
                        })
                        $("#tablaReporteAdminLoad").load("reportesAdmin/reporteAdmin.php", function (response, status, xhr) { });
                        $('#frmAgregarSolucionReporte')[0].reset();
                    }else{
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Error al agregar solucion ' + respuesta,
                        })
                    }
                }
            });
        return false
}