<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $ocultar_menu = true; include_once('includes/header-area-personal.php'); ?>
</header>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <section class="area-personal bg-gray">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-3 xl-pr-30px xxl-pr-75px mb-75px xl-mb-0px wrapper-navegacion">
                    <h1 class="h3">Nuevo usuario</h1>
                    
                    <div class="intro">
                        <p>Rellene el siguiente formulario para darse de alta en QRads y comience a disfrutar de todas las ventajas que ofrece a sus usuarios registrados.</p>
                    </div>
                </div>

                <div class="col-xl-9 xl-pl-30px xxl-pl-75px pt-5px">
                    <form>
                        <div>
                            <h2 class="h4 mb-30px lg-mb-40px">Datos de acceso</h2>

                            <div class="campos mb-40px">
                                <div class="w-100">
                                    <input type="email" placeholder="Email *">
                                </div>

                                <div>
                                    <input type="password" placeholder="Contraseña *">
                                </div>

                                <div>
                                    <input type="password" placeholder="Repetir contraseña *">
                                </div>
                            </div>

                            <h2 class="h4 mb-30px lg-mb-40px">Información personal</h2>

                            <div class="campos">
                                <div>
                                    <input type="text" placeholder="Nombre *">
                                </div>

                                <div>
                                    <input type="text" placeholder="Apellidos *">
                                </div>

                                <div>
                                    <input type="number" placeholder="Teléfono *">
                                </div>

                                <div class="selectdiv">
                                    <label>
                                        <select name="cars" id="buscar-soluciones" form="">
                                            <option value="00" selected>Población *</option>
                                            <option value="01">Abaltzisketa</option>
                                            <option value="02">Aduna</option>
                                            <option value="03">Aizarnazabal</option>
                                            <option value="04">Albiztur</option>
                                            <option value="05">Alegia</option>
                                            <option value="06">Alkiza</option>
                                            <option value="07">Altzaga</option>
                                            <option value="08">Altzo</option>
                                            <option value="09">Amezketa</option>
                                            <option value="10">Andoain</option>
                                        </select>
                                    </label>
                                </div><!-- selectdiv -->

                                <div class="avatar w-100">
                                    <div class="img"><img src="gestor/recursos/uploads/imagenes/avatar.png"></div>

                                    <div class="subir-archivos">
                                        <div class="file-field input-field">
                                            <div class="file-path-wrapper">
                                                <input type="text" id="archivo" class="file-path validate">
                                            </div>
                                        
                                            <div class="btn icon">
                                                <span><i class="far fa-arrow-up-from-line"></i></span>
                                                <input type="file">
                                            </div>                                            
                                        </div>
                                    </div>
                                </div>

                                <p class="px-10px">[ Puede actualizar la imagen para el avatar de su perfil de usuario ]</p>
                            </div><!-- campos -->
                            
                            <!--
                                <div class="subir-archivos">
                                    <div class="file-field input-field">
                                        <div class="btn">
                                            <span>Añadir imagen</span>
                                            <input type="file">
                                        </div>

                                        <div class="file-path-wrapper">
                                            <input type="text" id="archivo" class="file-path validate">
                                        </div>
                                    </div>
                                    <p class="px-25px pt-10px mb-0px">Puede añadir una imagen para el avatar de su perfil de usuario.</p>
                                </div>
                            -->

                            <div class="flex x-axis space-between nowrap py-20px">
                                <div>
                                    
                                </div>

                                <div>
                                    <p class="nowrap">* Obligatorio</p>
                                </div>
                            </div>

                            <hr class="big">

                            <div>
                                <p><small>Los datos que va a proporcionar para la utilización del presente servicio serán incorporados a un fichero automatizado de datos de carácter personal responsabilidad de QRads S.L. conforme a lo establecido en el artículo 4 de la Ley de Protección de Datos. El hecho de que facilite los datos solicitados supone su expreso consentimiento a la transferencia de sus datos al responsable del tratamiento, así como a lo estipulado en la política de protección de datos del presente website.</small></p>

                                <ul class="flex x-axis y-center space-between spacing-5px my-40px">
                                    <li class="mb-30px">
                                        <label for="condiciones-privacidad" class="condiciones">
                                            <input type="checkbox" name="condiciones-privacidad" id="condiciones-privacidad" class="my-checkbox">
                                            <span>He leído y acepto los <a href="#">términos y condiciones</a></span>
                                        </label>
                                    </li>
                                    <li>
                                        <img src="style/img/recaptcha.png">
                                    </li>
                                </ul>
                            </div>

                            <div class="flex x-axis">
                                <div>
                                    <a href="#" class="btn solid"><span>CREAR CUENTA</span></a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>


<!-- FOOTER
======================================================================================================= -->
<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>