$(document).ready(function () {
    $("#tablaReporteClienteLoad").load("reportesCliente/tablaReporteCliente.php", function (response, status, xhr) {
        if (status == "error") {
            console.log("Error al cargar la tabla: " + xhr.status + " " + xhr.statusText);
        } else {
            console.log("Tabla cargada correctamente");
        }
    });
});

function agregarNuevoReporte() {
    $.ajax({
        type: "POST",
        url: "../procesos/reportesCliente/agregarNuevoReporte.php",
        data: $("#frmNuevoReporte").serialize(),
        success: function (response) {
            console.log("Respuesta del servidor:", response);
            response = response.trim();
            if (response == 1) {
                $("#tablaReporteClienteLoad").load("reportesCliente/tablaReporteCliente.php");
                Swal.fire({
                    icon: 'success',
                    title: 'Reporte agregado correctamente',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#frmNuevoReporte')[0].reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al agregar reporte: ' + response,
                });
            }
        }
    });
    return false;
}

function eliminarReporteCliente(idReporte) {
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
                url: "../procesos/reportesCliente/eliminarReporteCliente.php",
                method: "POST",
                data: 'idReporte=' + idReporte,
                success: function (respuesta) {
                    response = respuesta.trim();
                    if (response == 1) {
                        $("#tablaReporteClienteLoad").load("reportesCliente/reporteCliente.php", function (response, status, xhr) { });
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




