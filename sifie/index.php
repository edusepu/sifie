<?php
session_start();
if($_SESSION["s_usuario"] === null){
    header("Location: login.php");
}
?>
<!doctype html>
<html>
    <head>
        <link rel="shortcut icon" href="#" />
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Sistema Integrado de la FIE</title>
        <link rel="shortcut icon" href="imagenes/icono.ico">

        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="stylesheet" href="plugins/sweetalert2/sweetalert2.min.css">
        <link rel="stylesheet" type="text/css" href="fuentes/iconic/css/material-design-iconic-font.min.css">


    </head>

    <body>
      <div class="container-login">
        <div class="wrap-login">
            <div style="text-align: center;position: relative; top: -50px;">
                <img src="imagenes/logoBlanco.ico"  style="background: #E8F0FE; border-radius: 50%; max-height: 130px;">
                <!-- <img src="imagenes/EST.png" width="50%"> -->

            </div>




            <div class="container-login-form-btn">
                <div class="row">
                    <div class="col-md-6">
                        <div class="wrap-login-form-btn">
                            <div class="login-form-bgbtn"></div>
                            <a class='btn btn-success btn-block mb-3' href='efectos' role='button'>SISTEMA DE EFECTOS</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="wrap-login-form-btn">
                            <div class="login-form-bgbtn"></div>
                            <a class='btn btn-success btn-block mb-3' href='guardia' role='button'>GUARDIA</a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="wrap-login-form-btn">
                            <div class="login-form-bgbtn"></div>
                            <a class='btn btn-success btn-block mb-3' href='tv' role='button'>Imagenes TV</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="wrap-login-form-btn">
                            <div class="login-form-bgbtn"></div>
                            <a class='btn btn-success btn-block mb-3' href='tarjetasIngreso' role='button'>Tarjetas de Ingreso</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="wrap-login-form-btn">
                            <div class="login-form-bgbtn"></div>
                            <a class='btn btn-success btn-block mb-3' href='{{ route("parte-novedades.crear-o-actualizar") }}' role='button'>Parte de Novedades</a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>


    <!--  <script src="jquery/jquery-3.3.1.min.js"></script> -->
    <!--  <script src="bootstrap/js/bootstrap.min.js"></script>

     <script src="plugins/sweetalert2/sweetalert2.all.min.js"></script> -->
<!--      <script src="js/codigo.js"></script>
 -->    </body>
</html>

