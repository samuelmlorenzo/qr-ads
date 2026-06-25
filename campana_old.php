<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'campana'; include_once('includes/header-ofertas.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/panel-lateral.php'); ?>
<?php include_once('includes/menu-lateral.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <!--
        <section id="filter-mobile-wrapper">
            <div class="container">
                <form class="busqueda">
                    <input type="text" maxlength="5" placeholder="CP" class="cp">
                </form>
            </div>
        </section>
    -->

    <?php include_once('includes/selector-provincia-mobile.php'); ?>

    <section class="destacada cabecera-campana" style="background-image: url('gestor/recursos/uploads/imagenes/home/mediamarkt.jpg')">
        <div class="container-fluid">                
            <div class="panel">
                <h1>MediaMarkt</h1>                
            </div><!-- panel -->
        </div><!-- container -->
    </section><!-- destacada -->

    <section class="campana">
        <div class="container-fluid">
            <div class="flex x-axis space-between y-center last-right mb-20px">
                <div>
                    
                </div>
                <div>
                    <ul class="breadcrumb">
                        <li><a href="index.php" class="btn sm solid green-light"><i class="fas fa-chevron-left"></i><span>INICIO</span></a></li>
                        <li><a href="categoria.php" class="btn sm solid green-light"><span>ELECTRÓNICA</span></a></li>
                    </ul>
                </div>
            </div><!-- flex -->

            <div class="row gx-wide">
                <div class="col-md-6 col-lg-5">
                    <div class="flex x-axis space-between y-center my-20px">
                        <div class="fecha">Hasta el 1 de agosto</div>
                    </div><!-- flex -->
                    
                    <h2>Let's go party!</h2>

                    <h3 class="h5">Celebra nuestro 24 aniversario con las mejores ofertas.</h3>

                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aspernatur pariatur culpa quidem at iusto laborum, eligendi quibusdam animi obcaecati id quas exercitationem a corporis illo nihil perferendis voluptatibus, ex dolorem.</p>

                    <hr class="my-30px">

                    <div class="acceso-externo">
                        <p>Si quieres acceder al sitio web de MediaMarkt hac click en el siguiente botón:</p>

                        <a href="https://www.mediamarkt.es/" class="btn" target="_blank"><span>MediaMarkt</span><i class="far fa-arrow-up-right"></i></a>
                    </div><!-- acceso-externo -->
                </div><!-- col -->

                <div class="col-md-6 offset-lg-1 mt-50px md-mt-0px">
                    <div class="embed-container">
                        <iframe width="" height="" src="https://www.youtube.com/embed/peXMmVP1ULs" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div><!-- embed container -->

                    <div class="mt-20px">
                        <a href="" class="btn solid dark" target="_blank"><span>Catálogo</span><i class="far fa-arrow-down-to-line"></i></a>
                    </div><!-- mt-20px -->
                </div><!-- col -->
            </div><!-- row -->
        </div><!-- container -->
    </section>
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>