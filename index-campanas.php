<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'campanas'; include_once('includes/header-ofertas.php'); ?>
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
    <section class="destacada" style="background-image: url('gestor/recursos/uploads/imagenes/home/eroski.jpg')">
        <a href="campana.php">
            <div class="container-fluid">
                <div class="panel">
                    <div class="categoria">ALIMENTACIÓN</div>
                    <div class="fecha">Del 1 al 15 de julio</div>
                    <h1>Eroski</h1>
                    <p>50% en frutas y verduras de proximidad</p>
                    <span class="btn lg solid mt-auto"><span>Oferta</span></span>
                </div>
            </div>
        </a>
    </section>
    -->

    <section class="sm-top xs-pt-0px">
        <div class="container-fluid campanas">
            <!--
            <div class="row gx-6">
                <div class="col-12">
                    <a href="campana.php" class="panel xl" style="background-image: url('gestor/recursos/uploads/imagenes/home/mediamarkt.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h2>MediaMarkt</h2>
                            <p>Ofertas en todas las marcas de telefonía en la quincena del smarthone</p>
                        </div>
                    </a>
                </div>
            </div>
            -->

            <div class="row gx-5 listado">
                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/superamara.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>SuperAmara</h3>
                            <p>20% en pescadería</p>
                        </div>
                    </a><!-- panel -->
                </div><!-- col -->
            
                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/pc-componentes.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>PC Componentes</h3>
                            <p>20% en todos los periféricos</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/dia.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Día</h3>
                            <p>20% en todos los productos del nuevo supermercado de Usurbil</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/fnac.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Hasta el 15 de agosto</div>
                            <h3>Fnac</h3>
                            <p>Aprovecha las grandes ofertas de la quincena de la fotografía</p>
                        </div>

                        <!--<span class="btn solid mt-30px"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/bm.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>BM</h3>
                            <p>Aprovecha las promociones por la apertura del nuevo supermercado en Hernani</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/worten.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Worten</h3>
                            <p>Aprovecha las promociones por la nueva apertura en el Centro Comercial Garbera</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/carrefour0.jpg')">                        
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Carrefour</h3>
                            <p>2x1 en productos seleccionados</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/lidl.jpg')">
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>LIDL</h3>
                            <p>3x2 en cervezas de importación</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/tien21.jpg')">
                        <div>
                            <div class="categoria">ELECTRÓNICA</div>
                            <div class="fecha">Hasta del 31 de agosto</div>
                            <h3>Tien21</h3>
                            <p>Grandes descuentos en nuestra gama para el hogar</p>
                        </div>

                        <!--<span class="btn solid mt-30px"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->

                <div class="col-md-6">
                    <a href="campana.php" class="panel" style="background-image: url('gestor/recursos/uploads/imagenes/home/mercadona2.jpg')">                    
                        <div>
                            <div class="categoria">ALIMENTACIÓN</div>
                            <div class="fecha">Del 1 al 15 de julio</div>
                            <h3>Mercadona</h3>
                            <p>25% en charcutería</p>
                        </div>

                        <!--<span class="btn solid mt-auto"><span>Oferta</span></span>-->
                    </a><!-- panel -->
                </div><!-- col -->
            </div><!-- row -->

            <ul class="paginacion mt-50px mb-0px">
                <li><a href="#"></a></li>
                <li><a href="#" class="active">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><span>...</span></a></li>
                <li><a href="#">6</a></li>
                <li><a href="#"></a></li>
            </ul><!-- paginacion -->
        </div><!-- container -->
    </section>
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>


</body>

</html>