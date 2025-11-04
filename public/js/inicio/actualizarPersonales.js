function actualizarDatosPersonales() {
    $.ajax({
        url: '../procesos/inicio/actualizarPersonales.php',
        type: 'POST',
        data: $('#frmActualizarDatosPersonales').serialize(),
        dataType: 'json',
        success: function(respuesta){
            if (respuesta == 1) {
                Swal.fire({
                    icon: 'success',
                    title: 'Datos Actualizados con exito',
                    showConfirmButton: false,
                    timer: 1500
                })
                location.reload();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al actualizar los datos' + respuesta,
                })
            }
        }
    })
    return false;
}

function obtenerDatosPersonalesInicio(idUsuario){
    $.ajax({
        url: '../procesos/usuarios/crud/obtenerDatosUsuario.php',
        type: 'POST',
        data: "idUsuario=" + idUsuario,
        dataType: 'json',
        success: function(data){
            console.log(data);
            $('#paternoInicio').val(data['paterno']);
            $('#maternoInicio').val(data['materno']);
            $('#nombreInicio').val(data['nombrePersona']);
            $('#telefonoInicio').val(data['telefono']);
            $('#correoInicio').val(data['correo']);
            $('#fechaNacInicio').val(data['fechaNacimiento']);
        }
    })
}

