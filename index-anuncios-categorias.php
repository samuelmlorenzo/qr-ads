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
    <section id="filter-mobile-wrapper">
        <div class="container">
            <form class="busqueda">
                <div class="selectdiv">
                    <label>
                        <select name="provincia" id="provincia" form="">
                            <option value="00" selected>PROVINCIA</option>
                            <option value="01">ÁLAVA</option>
                            <option value="02">GUIPÚZCOA</option>
                            <option value="03">NAVARRA</option>
                            <option value="04">VIZCAYA</option>
                        </select>
                    </label>
                </div>
            </form>
        </div><!-- container -->
    </section><!-- filtros-mobile -->

    <section class="mapa-categorias">
        <div class="mapa">
            <img src="gestor/recursos/uploads/imagenes/masterplan.jpg">

            <a href="#" class="btn solid white md" style="left: 23%; top: 54%;"><span>Motor</span></a>

            <a href="#" class="btn solid white md" style="left: 25%; top: 29%;"><span>Hogar</span></a>

            <a href="#" class="btn solid white md" style="left: 29%; top: 69%;"><span>Moda</span></a>

            <a href="#" class="btn solid white md" style="left: 39%; top: 31%;"><span>Restauración</span></a>

            <a href="#" class="btn solid white md" style="left: 41%; top: 46%;"><span>Tecnología</span></a>

            <a href="#" class="btn solid white md" style="left: 46%; top: 75%;"><span>Alimentación</span></a>

            <a href="#" class="btn solid white md" style="left: 52%; top: 57%;"><span>Entretenimiento</span></a>

            <a href="#" class="btn solid white md" style="left: 57%; top: 29%;"><span>Mascotas</span></a>

            <a href="#" class="btn solid white md" style="left: 66%; top: 71%;"><span>Belleza</span></a>

            <a href="#" class="btn solid white md" style="left: 75%; top: 46%;"><span>Salud & Bienestar</span></a>
        </div><!-- mapa categorias -->
    </section>
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>

<?php include_once('includes/scripts.php'); ?>

</body>

</html>