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
    <section class="login">
        <div class="panel login">
            <h1 class="h4 mb-30px lg-mb-40px">Área personal</h1>

            <form>
                <input id="" name="usuario" type="email" placeholder="Email">

                <input id="" name="contrasena" type="password" placeholder="Contraseña">

                <div class="acciones">
                    <div>
                        <a href="area-personal.php" class="btn solid"><span>Acceder</span></a>
                    </div>

                    <div>
                        <a href="#contrasena" class="btn underlined sm" data-fancybox>He olvidado mi contraseña</a>
                    </div>
                </div><!--acciones -->

                <hr>

                <!--
                <div class="acciones">
                    <div>
                        <span>¿No estás registrado en QRads?</span>
                    </div>
                    <div>
                        <a href="#" class="btn sm solid dark"><span>Crear una cuenta</span></a>
                    </div>
                </div>
                -->

                <h2 class="h6 strong">¿Aún te has registrado en QRads?</h2>
                <a href="registro.php" class="btn sm solid dark"><span>Crear una cuenta</span></a>
            </form>
        </div><!-- panel -->
    </section><!-- login -->
</main>


<!-- FOOTER
======================================================================================================= -->
<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>


<!-- FANCYBOX
======================================================================================================= -->
<div id="contrasena" class="fancypanel">
    <div class="container">
        <h3>Recuperar contraseña</h3>
        <p>Introduce tu dirección de correo electrónico y recibirás un enlace para restablecer tu contraseña.</p>

        <form>
            <input id="" name="email" type="text" placeholder="Email">

            <div class="flex x-axis mt-30px">
                <a href="#" class="btn solid">ENVIAR</a>
            </div><!-- flex -->
        </form>
    </div><!-- container -->
</div><!-- contrasena -->

<?php include_once('includes/scripts.php'); ?>

</body>

</html>