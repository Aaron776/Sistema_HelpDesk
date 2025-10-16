function loginUsuario(){
    $.ajax({
        url: 'procesos/usuarios/login/loginUsuario.php',
        type: 'POST',
        data:$('#frmLogin').serialize(),
        success: function(res){
            console.log("Respuesta del servidor:", res); // 👀 debug
            res=res.trim();
            if(res==1){
                window.location.href="vistas/inicio.php";
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'El usuario o la contraseña son incorrectos',
                })
            }
        },
        error: function(err){
            console.log(err);
        }
    });
    return false;
}