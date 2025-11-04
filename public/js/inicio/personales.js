function datosPersonalesInicio(idUsuario){
    $.ajax({
        url: '../procesos/usuarios/crud/obtenerDatosUsuario.php',
        type: 'POST',
        data: "idUsuario=" + idUsuario,
        dataType: 'json',
        success: function(data){
            console.log(data);
            $('#paterno').text(data.paterno);
            $('#materno').text(data.materno);
            $('#nombre').text(data.nombrePersona);
            $('#telefono').text(data.telefono);
            $('#email').text(data.correo);
            $('#edad').text(data.fechaNacimiento);
        }
    })
}

