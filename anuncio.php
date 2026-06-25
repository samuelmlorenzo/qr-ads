<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'anuncios'; include_once('includes/header-anuncios.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral-anuncios.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <section class="sm-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xxl-10 offset-xxl-1 col-lg-12 offset-lg-0">
                    <div class="anuncio">
                        <div class="extra">
                            <a href="anuncios-perfil.php" class="usuario">
                                <div class="img">
                                    <img src="gestor/recursos/uploads/imagenes/avatar.png">
                                </div>
                                <div class="txt">
                                    <span class="nombre">Ane Arregi Rojo</span>
                                    <span class="poblacion">Urnieta</span>
                                </div>
                            </a>

                            <div class="acciones">
                                <a href="area-personal-mensajes.php" class="btn icon dark"><i class="fa-sharp fa-thin fa-comment"></i></a>
                            </div>
                        </div>

                        <div class="row info gx-6">
                            <div class="col-lg-5 col-md-6">
                                <div class="img">
                                    <span class="reservado"></span>
                                    <span class="favorito"></span>
                                    
                                    <div class="slick carrusel-anuncio">
                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>

                                        <div class="slick-slide">
                                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-7 col-md-6">
                                <div class="txt">
                                    <ul class="flex x-axis spacing-5px mb-20px">
                                        <li>
                                            <a href="categoria.php" class="btn sm solid green-light"><span>AUTOMOCIÓN</span></a>
                                        </li>
                                        <li>
                                            <span class="btn sm transparent nolink"><i class="fas fa-location-dot"></i><span>Oiartzun, Gipuzkoa (País Vasco)</span></span>
                                        </li>
                                    </ul>

                                    <h2 class="titulo h3">Yamaha FZ900S</h2>
                                    <span class="precio h4"> 4500 €</span>
                                    <p class="estado">En buen estado</p>

                                    <div class="descripcion">
                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aspernatur pariatur culpa quidem at iusto laborum, eligendi quibusdam animi obcaecati id quas exercitationem a corporis illo nihil perferendis voluptatibus, ex dolorem.</p>
                                    </div>                                

                                    <ul class="flex x-axis spacing-10px item-mb-20px mb-20px">
                                        <li>
                                            <a href="area-personal-mensajes.php" class="btn solid"><span>ENVIAR MENSAJE</span></a>
                                        </li>

                                        <li>
                                            <span class="btn guardar-favorito"><span>GUARDAR COMO FAVORITO</span></span>
                                        </li>
                                    </ul>

                                    <span class="btn sm transparent red"><i class="fa-regular fa-triangle-exclamation"></i><span>Denunciar producto</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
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