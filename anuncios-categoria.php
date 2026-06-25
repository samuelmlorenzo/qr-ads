<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'anuncios'; $active2 = 'deportes'; include_once('includes/header-anuncios.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral-anuncios.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <?php include_once('includes/selector-provincia-mobile.php'); ?>

    <section class="sm-top xs-pt-0px">
    <div class="container-fluid">
            <div class="cabecera-categoria">
                <div class="flex x-axis space-between y-center last-right mobile-reverse mb-20px">
                    <div>
                        <h2>Deportes</h2>
                    </div>
                    <div>
                        <ul class="breadcrumb">
                            <li><a href="index.php" class="btn sm solid green-light"><i class="fas fa-chevron-left"></i><span>ANUNCIOS</span></a></li>
                        </ul>
                    </div>
                </div><!-- flex -->
            </div><!-- cabecera-categoria -->
        </div><!-- container -->

        <div class="container-fluid campanas anuncios">
            <div class="row gx-5 listado">
                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">MOTOS</div>
                            <h3 class="titulo h5">Yamaha FZ900S</h3>
                            <span class="precio h6"> 4500 €</span>
                        </div>

                        <div class="img">
                            <span class="reservado"></span>
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">TELEFONÍA</div>
                            <h3 class="titulo h5">Xiaomi Redmi Note 13 Pro</h3>
                            <span class="precio h6">95 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/telefono.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">OTROS DEPORTES</div>
                            <h3 class="titulo h5">Tabla de surf All Merrick Rook 15</h3>
                            <span class="precio h6">145 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito active"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/tabla.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">ELECTRODOMÉSTICOS</div>
                            <h3 class="titulo h5">Ventilador Dyson Eco Silence</h3>
                            <span class="precio h6">65 €</span>
                        </div>

                        <div class="img">
                            <span class="reservado"></span>
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/ventilador.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">HOGAR Y JARDÍN</div>
                            <h3 class="titulo h5">Robot cortacésped de jardín</h3>
                            <span class="precio h6">90 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/cortacesped.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">TENIS Y PÁDEL</div>
                            <h3 class="titulo h5">Paletero Wilson Fernando Belasteguín</h3>
                            <span class="precio h6">35 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/paletero.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">MODA Y ACCESORIOS</div>
                            <h3 class="titulo h5">Mochila cordura tipo militar</h3>
                            <span class="precio h6">40 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/mochila.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">OTROS DEPORTES</div>
                            <h3 class="titulo h5">Traje neopreno chica Rip Curl</h3>
                            <span class="precio h6">90 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito active"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/neopreno.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">CINE, LIBROS Y MÚSICA</div>
                            <h3 class="titulo h5">La Catedral - César Mallorquí</h3>
                            <span class="precio h6">6 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/libro.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">HOGAR Y JARDÍN</div>
                            <h3 class="titulo h5">Silla colgante</h3>
                            <span class="precio h6">179 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/silla.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">MODA Y ACCESORIOS</div>
                            <h3 class="titulo h5">Oakley SUtro Lite Sweep</h3>
                            <span class="precio h6">110 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/gafas.jpg">
                        </div>
                    </a>
                </div>

                <div class="col-xxl-2 col-lg-3 col-md-4 col-6">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">TECOLOGÍA Y ELECTRÓNICA</div>
                            <h3 class="titulo h5">Altavoz JBL Pulse 5</h3>
                            <span class="precio h6">83,50 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/altavoz.jpg">
                        </div>
                    </a>
                </div>
            </div>

            <ul class="paginacion mt-50px mb-0px">
                <li><a href="#"></a></li>
                <li><a href="#" class="active">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><span>...</span></a></li>
                <li><a href="#">6</a></li>
                <li><a href="#"></a></li>
            </ul><!-- paginacion -->
        </div>
    </section>
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>