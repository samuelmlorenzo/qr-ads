<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'campanas'; $active2 = 'electronica'; $active3 = 'electronica'; include_once('includes/header-ofertas.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <?php include_once('includes/selector-provincia-mobile.php'); ?>

    <!--
    <section class="destacada" style="background-image: url('gestor/recursos/uploads/imagenes/home/mediamarkt.jpg')">    
        <a href="campana.php">
            <div class="container-fluid">
                <div class="panel">
                    <div class="fecha">Del 1 al 15 de julio</div>
                    <h1>MediaMarkt</h1>
                    <p>Ofertas en todas las marcas de telefonía en la quincena del smarthone</p>
                    <span class="btn lg solid mt-30px"><span>Oferta</span></span>
                </div>
            </div>
        </a>
    </section>
    -->

    <section class="sm xs-pt-0px">
        <div class="container-fluid">
            <div class="cabecera-categoria">
                <div class="flex x-axis space-between y-center last-right mobile-reverse mb-20px">
                    <div>
                        <h2>Electrónica</h2>
                    </div>
                    <div>
                        <ul class="breadcrumb">
                            <li><a href="index-campanas.php" class="btn sm solid green-light"><i class="fas fa-chevron-left"></i><span>CAMPAÑAS</span></a></li>
                        </ul>
                    </div>
                </div><!-- flex -->

                <ul class="menu-categorias">
                    <li><a href="#" class="btn outline sm active">TODAS</a></li>
                    <li><a href="#" class="btn outline sm">AUDIO & HiFi</a></li>
                    <li><a href="#" class="btn outline sm">ELECTRODOMÉSTICOS</a></li>
                    <li><a href="#" class="btn outline sm">FOTOGRAFÍA</a></li>
                    <li><a href="#" class="btn outline sm">GAMING</a></li>
                    <li><a href="#" class="btn outline sm">INFORMÁTICA</a></li>
                    <li><a href="#" class="btn outline sm">TELEFONÍA</a></li>
                    <li><a href="#" class="btn outline sm">TELEVISIÓN</a></li>
                </ul><!-- flex -->
            </div><!-- cabecera-categoria -->
        </div><!-- container -->

        <div class="container-fluid campanas">
            <div class="row gx-5 listado">
                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/pc-componentes.jpg')">
                        <div>
                            <div class="fecha">Hasta 31 de agosto</div>
                            <h3>PC Componentes</h3>
                            <p>20% en todos los periféricos</p>
                        </div>
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/worten.jpg')">
                        <div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Worten</h3>
                            <p>Aprovecha las promociones por la nueva apertura en el Centro Comercial Garbera</p>
                        </div>
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/tien21.jpg')">
                        <div>
                            <div class="fecha">Hasta del 31 de agosto</div>
                            <h3>Tien21</h3>
                            <p>Grandes descuentos en nuestra gama para el hogar</p>
                        </div>
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/fnac.jpg')">
                        <div>
                            <div class="fecha">Hasta el 15 de agosto</div>
                            <h3>Fnac</h3>
                            <p>Aprovecha las grandes ofertas de la quincena de la fotografía</p>
                        </div>
                    </a><!-- panel -->
                </div><!-- col -->
            </div><!-- row -->
        </div><!-- container -->

        <div class="container-fluid">
            <ul class="paginacion mt-50px mb-0px">
                <li><a href="#"><i class="far fa-chevron-left"></i></a></li>
                <li><a href="#" class="active">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><span>...</span></a></li>
                <li><a href="#">6</a></li>
                <li><a href="#"><i class="far fa-chevron-right"></i></a></li>
            </ul>
        </div><!-- container -->
    </section><!-- destacada -->
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>