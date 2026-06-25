<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active2 = 'favoritos'; include_once('includes/header-area-personal.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/panel-lateral-area-personal.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <section class="area-personal bg-gray">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-3 xl-pr-30px xxl-pr-75px mb-75px xl-mb-0px wrapper-navegacion">
                    <h1 class="h3">Área personal</h1>
                    
                    <div class="intro">
                        <p>Aquí puede consultar y editar sus datos personales, crear o editar anuncios, gestionar sus anuncios favoritos y revisar el historial de mensajes con otros usuarios.</p>
                    </div>

                    <div id="wrapper-panel-lateral">
                        <div class="inner-lateral">
                            <div class="inner">
                                <div class="accordion" id="accordion">
                                    <div class="card">
                                        <div class="card-header">
                                            <a href="area-personal.php" class="btn btn-link <?php echo ($active2 == 'datos')?'active':'' ?>" type="button">
                                                DATOS PERSONALES
                                            </a>
                                        </div><!-- card-header -->
                                    </div><!-- card -->

                                    <div class="card">
                                        <div class="card-header" id="filtro_01">
                                            <button class="btn btn-link arrow collapsed <?php echo ($active2 == 'anuncios')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_01" aria-expanded="false" aria-controls="wrap_filtro_01" type="button">
                                                ANUNCIOS
                                            </button>
                                        </div><!-- card-header -->

                                        <div id="wrap_filtro_01" class="collapse" aria-labelledby="filtro_01" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                <ul>
                                                    <li>
                                                        <a href="area-personal-gestionar.php" class="<?php echo ($active4 == 'anuncios-gestionar')?'active':'' ?>">MIS ANUNCIOS</a>
                                                    </li>
                                                    <li>
                                                        <a href="area-personal-nuevo-anuncio.php" class="<?php echo ($active4 == 'anuncios-nuevo')?'active':'' ?>">NUEVO ANUNCIO</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div><!-- collapse -->
                                    </div><!-- card -->

                                    <div class="card">
                                        <div class="card-header">
                                            <a href="area-personal-favoritos.php" class="btn btn-link <?php echo ($active2 == 'favoritos')?'active':'' ?>" type="button">
                                                FAVORITOS
                                            </a>
                                        </div><!-- card-header -->
                                    </div><!-- card -->

                                    <div class="card">
                                        <div class="card-header">
                                            <a href="area-personal-mensajes.php" class="btn btn-link <?php echo ($active2 == 'mensajes')?'active':'' ?>" type="button">
                                                MENSAJES
                                            </a>
                                        </div><!-- card-header -->
                                    </div><!-- card -->
                                </div>
                            </div>
                        </div><!-- inner-panel -->
                    </div><!-- wrapper-panel-lateral -->
                </div>

                <div class="col-xl-9 xl-pl-30px xxl-pl-75px pt-5px">
                    <h2 class="h4 mb-30px lg-mb-40px">Favoritos</h2>

                    <div class="gestionar-anuncios favoritos">
                        <div class="row">
                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Yamaha FZ900S</span>
                                                <span class="precio h6">4500 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/telefono.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Xiaomi Redmi Note 13 Pro</span>
                                                <span class="precio h6">95 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/tabla.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Tabla de surf All Merrick Rook 15</span>
                                                <span class="precio h6">145 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/ventilador.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Ventilador Dyson Eco Silence</span>
                                                <span class="precio h6">65 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/cortacesped.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Robot cortacésped de jardín</span>
                                                <span class="precio h6">90 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/paletero.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Paletero Wilson Fernando Belasteguín</span>
                                                <span class="precio h6">35 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/mochila.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Mochila cordura tipo militar</span>
                                                <span class="precio h6">40 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
                                    </div>
                                </a>
                            </div>

                            <div class="col-xxl-3 col-md-4 col-6">
                                <a href="#" class="anuncio">
                                    <div class="info">
                                        <div class="top">
                                            <div class="img">
                                                <img src="gestor/recursos/uploads/imagenes/anuncios/neopreno.jpg">
                                            </div>
                                            <div class="txt">
                                                <span class="titulo h5">Traje neopreno chica Rip Curl</span>
                                                <span class="precio h6">90 €</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="acciones">
                                        <span class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></span>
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