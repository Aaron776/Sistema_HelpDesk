$(document).ready(function () {
  $("#tablaUsuariosLoad").load(
    "usuarios/tablaUsuarios.php",
    function (response, status, xhr) {
      if (status == "error") {
        console.log(
          "Error al cargar la tabla: " + xhr.status + " " + xhr.statusText
        );
      } else {
        console.log("Tabla cargada correctamente");
      }
    }
  );
});

function agregarUsuario() {
  $.ajax({
    type: "POST",
    url: "../procesos/usuarios/crud/agregarNuevoUsuario.php",
    data: $("#frmAgregarUsuario").serialize(),
    success: function (response) {
      console.log("Respuesta del servidor:", response); // 👀 debug

      if (response == 1) {
        $("#tablaUsuariosLoad").load(
          "usuarios/tablaUsuarios.php",
          function (response, status, xhr) {}
        );
        Swal.fire({
          icon: "success",
          title: "Usuario agregado correctamente",
          showConfirmButton: false,
          timer: 1500,
        });
        $("#frmAgregarUsuario")[0].reset();
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Error al agregar usuario " + response,
        });
      }
    },
  });
  return false;
}

function obtenerDatosUsuario(idUsuario) {
  $.ajax({
    type: "POST",
    url: "../procesos/usuarios/crud/obtenerDatosUsuario.php",
    data: "idUsuario=" + idUsuario,
    success: function (response) {
      console.log("Respuesta del servidor:", response); // 👀 debug
      response = jQuery.parseJSON(response);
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
    },
  });
  return false;
}

function actualizarUsuario() {
  $.ajax({
    type: "POST",
    url: "../procesos/usuarios/crud/actualizarUsuario.php",
    data: $("#frmActualizarUsuario").serialize(),
    success: function (response) {
      console.log("Respuesta del servidor:", response); // 👀 debug
      response = response.trim();
      if (response == 1) {
        $("#tablaUsuariosLoad").load(
          "usuarios/tablaUsuarios.php",
          function (response, status, xhr) {}
        );
        $("#modalActualizarUsuario").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Usuario actualizado correctamente",
          showConfirmButton: false,
          timer: 1500,
        });
        $("#frmActualizarUsuario")[0].reset();
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Error al actualizar usuario " + response,
        });
      }
    },
  });
  return false;
}

function agregarIdUsuarioReset(idUsuario) {
  $("#idUsuarioReset").val(idUsuario);
}

function resetPassword() {
  $.ajax({
    type: "POST",
    url: "../procesos/usuarios/extras/resetPassword.php",
    data: $("#frmActualizarPassword").serialize(),
    success: function (response) {
      console.log("Respuesta del servidor:", response); // 👀 debug
      response = response.trim();
      if (response == 1) {
        Swal.fire({
          icon: "success",
          title: "Contraseña actualizada correctamente",
          showConfirmButton: false,
          timer: 1500,
        });
        $("#frmActualizarPassword")[0].reset();
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Error al actualizar contraseña " + response,
        });
      }
    },
  });
  return false;
}

function cambioEstatusUsuario(idUsuario) {
  $.ajax({
    type: "POST",
    url: "../procesos/usuarios/extras/cambioEstatus.php",
    data: "idUsuario=" + idUsuario,
    success: function (response) {
      console.log("Respuesta del servidor:", response); // 👀 debug
      response = response.trim();
      if (response == 1 || response == 2) {
        $("#tablaUsuariosLoad").load(
          "usuarios/tablaUsuarios.php",
          function (response, status, xhr) {}
        );
        Swal.fire({
          icon: "success",
          title: "Estado del Usuario actualizado correctamente",
          showConfirmButton: false,
          timer: 1500,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Error al actualizar el estado del usuario " + response,
        });
      }
    },
  });
  return false;
}

function eliminarUsuario(idUsuario) {
    Swal.fire({
        title: '¿Estás seguro de eliminar este usuario?',
        text: "Una vez eliminado no podrá ser recuperado",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                data: $('#frmEliminarUsuario_' + idUsuario).serialize(),
                url: "../procesos/usuarios/crud/eliminarUsuario.php",
                success: function(respuesta) {
                    respuesta = respuesta.trim();
                    if (respuesta == 1) {
                        Swal.fire(":)", "El usuario fue eliminado con éxito!", "success");
                        $('#tablaUsuariosDataTable').load('usuarios/tablaUsuarios.php');
                    } else {
                        Swal.fire(":(", "Error al eliminar el usuario: " + respuesta, "error");
                        console.log(respuesta);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error AJAX:", error);
                    Swal.fire("Error", "Hubo un problema con la petición", "error");
                }
            });
        }
    });
}
