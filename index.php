<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = ''; include_once('includes/header-index.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral.php'); ?>


<!-- PANEL EMERGENTE PROVINCIA
======================================================================================================= -->
<?php include_once('includes/panel-provincia.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <div id="overlay"></div>

    <?php include_once('includes/selector-provincia-mobile.php'); ?>

    <section class="sm home access">
        <div class="container-fluid">
            <div class="title">
                <div>
                    <h2 class="h3"><span>Campañas</span></h2>
                </div>

                <div>
                    <a href="index-campanas.php" class="btn icon"><span><i class="far fa-plus-large"></i></span></a>
                </div>
            </div>

            <div class="slick carrusel campanas slick-equal-height">
                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/mediamarkt.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>MediaMarkt</h3>
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/superamara.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>SuperAmara</h3>
                        </div>
                    </a><!-- panel -->
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/pc-componentes.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>PC Componentes</h3>
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/dia.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Día</h3>
                        </div>
                    </a><!-- panel -->
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/fnac.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Hasta el 15 de agosto</div>
                            <h3>Fnac</h3>
                        </div>
                    </a><!-- panel -->
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/bm.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>BM</h3>
                        </div>
                    </a><!-- panel -->
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/worten.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Worten</h3>
                        </div>
                    </a><!-- panel -->
                </div>
            </div>
        </div>
    </section>

    <section class="sm home access mosaic bg-green-light">
        <div class="container-fluid">
            <div class="title">
                <div>
                    <h2 class="h3"><span>Anuncios</span></h2>
                </div>

                <div>
                    <a href="index-anuncios.php" class="btn icon"><span><i class="far fa-plus-large"></i></span></a>
                </div>
            </div>

            <div class="slick carrusel campanas anuncios slick-equal-height">
                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">MOTOS</div>
                            <h3 class="titulo h5">Yamaha FZ900S</h3>
                            <span class="precio h5"> 4500 €</span>
                        </div>

                        <div class="img">
                            <span class="reservado"></span>
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">TELEFONÍA</div>
                            <h3 class="titulo h5">Xiaomi Redmi Note 13 Pro</h3>
                            <span class="precio h5">95 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito active"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/telefono.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">OTROS DEPORTES</div>
                            <h3 class="titulo h5">Tabla de surf All Merrick Rook 15</h3>
                            <span class="precio h5">145 €</span>
                        </div>

                        <div class="img">
                            <span class="reservado"></span>
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/tabla.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">ELECTRODOMÉSTICOS</div>
                            <h3 class="titulo h5">Ventilador Dyson Eco Silence</h3>
                            <span class="precio h5">65 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/ventilador.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">HOGAR Y JARDÍN</div>
                            <h3 class="titulo h5">Robot cortacésped de jardín</h3>
                            <span class="precio h5">90 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/cortacesped.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">TENIS Y PÁDEL</div>
                            <h3 class="titulo h5">Paletero Wilson Fernando Belasteguín</h3>
                            <span class="precio h5">35 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/paletero.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="anuncio.php" class="panel">
                        <div class="txt">
                            <div class="categoria">MODA Y ACCESORIOS</div>
                            <h3 class="titulo h5">Mochila cordura tipo militar</h3>
                            <span class="precio h5">40 €</span>
                        </div>

                        <div class="img">
                            <span class="favorito"></span>
                            <img src="gestor/recursos/uploads/imagenes/anuncios/mochila.jpg">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>