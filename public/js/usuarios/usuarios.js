$(document).ready(function () {
    $("#tablaUsuariosLoad").load("usuarios/tablaUsuarios.php", function(response, status, xhr){
        if(status == "error"){
            console.log("Error al cargar la tabla: " + xhr.status + " " + xhr.statusText);
        } else {
            console.log("Tabla cargada correctamente");
        }
    });
});


function actualizarNuevoUsuario() {
    $.ajax({
        type: "POST",
        url: "../procesos/usuarios/crud/agregarNuevoUsuario.php",
        data: $("#frmAgregarUsuario").serialize(),
        success: function (response) {
            console.log("Respuesta del servidor:", response); // 👀 debug

            if(response==1){
                $("#tablaUsuariosLoad").load("usuarios/tablaUsuarios.php", function(response, status, xhr){});
                Swal.fire({
                    icon: 'success',
                    title: 'Usuario agregado correctamente',
                    showConfirmButton: false,
                    timer: 1500
                })
                $('#frmAgregarUsuario')[0].reset();
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al agregar usuario '+response,
                })
            }
        }
    })
    return false;
}

function obtenerDatosUsuario(idUsuario){
    $.ajax({
        type: "POST",
        url: "../procesos/usuarios/crud/obtenerDatosUsuario.php",
        data: "idUsuario="+idUsuario,
        success: function (response) {
            console.log("Respuesta del servidor:", response); // 👀 debug
            response=jQuery.parseJSON(response);
            $("#idUsuario").val(response["idUsuario"]);
            $("#paternou").val(response["paterno"]);
            $("#maternou").val(response["materno"]);
            $("#nombreu").val(response["nombrePersona"]);
            $("#sexou").val(response["sexo"]);
            $("#telefonou").val(response["telefono"]);
            $("#correou").val(response["correo"]);
            $("#usuariou").val(response["nombreUsuario"]);
            $("#idRolu").val(response["idRol"]);
            $("#ubicacionu").val(response["ubicacion"]);
            $("#fechaNacimientou").val(response["fechaNacimiento"]);
        }
    })
    return false;
}

function actualizarUsuario() {
    $.ajax({
        type: "POST",
        url: "../procesos/usuarios/crud/actualizarUsuario.php",
        data: $("#frmActualizarUsuario").serialize(),
        success: function (response) {
            console.log("Respuesta del servidor:", response); // 👀 debug
            response=response.trim();
            if (response == 1) {
                $("#tablaUsuariosLoad").load("usuarios/tablaUsuarios.php", function (response, status, xhr) { });
                $("#modalActualizarUsuario").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: 'Usuario actualizado correctamente',
                    showConfirmButton: false,
                    timer: 1500
                })
                $('#frmActualizarUsuario')[0].reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al actualizar usuario ' + response,
                })
            }
        }
    })
    return false;
}
              


