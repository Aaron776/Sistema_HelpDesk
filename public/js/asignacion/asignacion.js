$(document).ready(function () {
    $("#tablaAsignacionesLoad").load("asignacion/tablaAsignacion.php", function (response, status, xhr) {
        if (status == "error") {
            console.log("Error al cargar la tabla: " + xhr.status + " " + xhr.statusText);
        } else {
            console.log("Tabla cargada correctamente");
        }
    });
});

function asignarEquipo() {
    $.ajax({
        url: "../procesos/asignacion/asignar.php",
        method: "POST",
        data: $("#frmAsignaEquipo").serialize(),
        success: function (respuesta) {
            response = respuesta.trim();
            if (response == 1) {
                $("#tablaAsignacionLoad").load("asignacion/tablaAsignacion.php", function (response, status, xhr) { });
                $("#modalAsignarEquipo").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: 'Equipo asignado correctamente',
                    showConfirmButton: false,
                    timer: 1500
                })
                $('#frmAsignaEquipo')[0].reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al asignar equipo ' + response,
                })
            }
        }
    });

    return false;
}

function eliminarAsignacion(idAsignacion) {
    Swal.fire({
        title: '¿Desea eliminar la asignacion?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, eliminar',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "../procesos/asignacion/eliminarAsignacion.php",
                method: "POST",
                data: 'idAsignacion=' + idAsignacion,
                success: function (respuesta) {
                    response = respuesta.trim();
                    if (response == 1) {
                        $("#tablaAsignacionLoad").load("asignacion/tablaAsignacion.php", function (response, status, xhr) { });
                        Swal.fire({
                            icon: 'success',
                            title: 'Asignacion eliminada correctamente',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Error al eliminar asignacion ' + response,
                        })
                    }
                }
            });
        }
    })
    return false;
}

