<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'tiendas'; include_once('includes/header-anuncios.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral-anuncios.php'); ?>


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
                    <h2 class="h3"><span>Campañas locales</span></h2>
                </div>

                <div>
                    <a href="index-campanas.php" class="btn icon"><span><i class="far fa-plus-large"></i></span></a>
                </div>
            </div>

            <div class="slick carrusel campanas locales">
                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/pizza.jpg')">
                        <div>
                            <div class="categoria">COMIDA PARA LLEVAR</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3 class="h4">2x1 en Pizzas</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-telepizza.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/polideportivo.jpg')">
                        <div>
                            <div class="categoria">AYUNTAMIENTO</div>
                            <div class="fecha">1 de Julio</div>
                            <h3 class="h4">Apertura de nuevo centro polideportivo de Alza</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-donostia.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/infantiles.jpg')">
                        <div>
                            <div class="categoria">EDUCACIÓN</div>
                            <div class="fecha">Del 1 de julio al 31 de agosto</div>
                            <h3 class="h4">Colonias infantiles en la naturaleza</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-hazi-hezi.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/academia.jpg')">
                        <div>
                            <div class="categoria">EDUCACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3 class="h4">Inglés para niñ@s de 1 a 12 años</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-pottoki.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/pizza.jpg')">
                        <div>
                            <div class="categoria">COMIDA PARA LLEVAR</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3 class="h4">2x1 en Pizzas</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-telepizza.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/polideportivo.jpg')">
                        <div>
                            <div class="categoria">AYUNTAMIENTO</div>
                            <div class="fecha">1 de Julio</div>
                            <h3 class="h4">Apertura de nuevo centro polideportivo de Alza</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-donostia.jpg">
                        </div>
                    </a>
                </div>
                
                <div class="slick-slide">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/tiendas/infantiles.jpg')">
                        <div>
                            <div class="categoria">EDUCACIÓN</div>
                            <div class="fecha">Del 1 de julio al 31 de agosto</div>
                            <h3 class="h4">Colonias infantiles en la naturaleza</h3>
                        </div>

                        <div class="logo">
                            <img src="gestor/recursos/uploads/imagenes/home/logo-hazi-hezi.jpg">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="sm pt-0px">
        <div class="container-fluid">
            <img src="gestor/recursos/uploads/imagenes/banner.png">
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
                            <img src="gestor/recursos/uploads/imagenes/anuncios/mochila.jpg">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="sm home access">
        <div class="container-fluid">
            <div class="title">
                <div>
                    <h2 class="h3"><span>Tiendas destacadas</span></h2>
                </div>

                <div>
                    <a href="index-campanas.php" class="btn icon"><span><i class="far fa-plus-large"></i></span></a>
                </div>
            </div>

            <div class="slick carrusel campanas anuncios tiendas slick-equal-height">
                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-fnac.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">Fnac</h3>
                                <div class="categoria">TECNOLOGÍA</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/fnac.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-bm.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">BM</h3>
                                <div class="categoria">ALIMENTACIÓN</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/bm.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-worten.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">Worten</h3>
                                <div class="categoria">TECNOLOGÍA</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/worten.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-dia.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">Día</h3>
                                <div class="categoria">ALIMENTACIÓN</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/dia.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-mediamarkt.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">MediaMarkt</h3>
                                <div class="categoria">TECNOLOGÍA</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/mediamarkt.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-superamara.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">SuperAmara</h3>
                                <div class="categoria">ALIMENTACIÓN</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/superamara.jpg">
                        </div>
                    </a>
                </div>

                <div class="slick-slide">
                    <a href="tienda.php" class="panel">
                        <div class="txt">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-pc_componentes.jpg">
                            </div>
                            <div>
                                <h3 class="titulo h5">PC Componentes</h3>
                                <div class="categoria">ALIMENTACIÓN</div>
                            </div>
                        </div>

                        <div class="img">
                            <img src="gestor/recursos/uploads/imagenes/home/pc-componentes.jpg">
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