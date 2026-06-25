<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active2 = 'anuncios'; $active4 = 'anuncios-nuevo'; include_once('includes/header-area-personal.php'); ?>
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
                                            <button class="btn btn-link arrow active <?php echo ($active2 == 'anuncios')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_01" aria-expanded="true" aria-controls="wrap_filtro_01" type="button">
                                                ANUNCIOS
                                            </button>
                                        </div><!-- card-header -->

                                        <div id="wrap_filtro_01" class="collapse show" aria-labelledby="filtro_01" data-bs-parent="#accordion">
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
                    <h2 class="h4 mb-30px lg-mb-40px">Nuevo anuncio</h2>

                    <form>
                        <div class="campos mb-0px">
                            <div class="w-100 mobile-hidden">
                                <ul class="radios botonera" id="selector_categoria_nuevo_anuncio">
                                    <li>
                                        <label for="categoria_1" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_1" class="" checked>
                                            <span>Alimentacion</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_2" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_2" class="">
                                            <span>Deportes</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_3" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_3" class="">
                                            <span>Hogar y decoración</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_4" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_4" class="">
                                            <span>Moda</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_5" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_5" class="">
                                            <span>Educación</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_6" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_6" class="">
                                            <span>Salud y belleza</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_7" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_7" class="">
                                            <span>Tecnología</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_8" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_8" class="">
                                            <span>Entretenimiento</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_9" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_9" class="">
                                            <span>Servicios locales</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_10" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_10" class="">
                                            <span>Automoción</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_11" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_11" class="">
                                            <span>Viajes y turismo</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_12" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_12" class="">
                                            <span>Mascotas</span>
                                        </label>
                                    </li>

                                    <li>
                                        <label for="categoria_13" class="">
                                            <input type="radio" name="categoria_nuevo_anuncio" id="categoria_13" class="">
                                            <span>Otros</span>
                                        </label>
                                    </li>
                                </ul>
                            </div>

                            <div class="w-100 desktop-hidden">
                                <div class="selectdiv">
                                    <label>
                                        <select name="cars" id="selector_categoria_nuevo_anuncio" form="">
                                            <option value="00" selected>Categoría *</option>
                                            <option value="01">Alimentación</option>
                                            <option value="02">Deportes</option>
                                            <option value="03">Hogar y decoración</option>
                                            <option value="04">Moda</option>
                                            <option value="05">Educación</option>
                                            <option value="06">Salud y belleza</option>
                                            <option value="07">Tecnología</option>
                                            <option value="08">Entretenimiento</option>
                                            <option value="09">Servicios locales</option>
                                            <option value="10">Automoción</option>
                                            <option value="11">Viajes y turismo</option>
                                            <option value="12">Mascotas</option>
                                            <option value="13">Otros</option>
                                        </select>
                                    </label>
                                </div><!-- selectdiv -->
                            </div>
                        </div>

                        <div class="row gx-5">
                            <div class="col-xl-6">
                                <div class="campos">
                                    <!--<span class="h6 strong">Título * <small class="thin">(máx. 60 caracteres)</small></span>-->

                                    <div class="counter w-100">
                                        <input type="text" placeholder="Título *" class="guardar contador" data-contador="nombre" data-max="60">
                                        <span data-total="nombre">60</span>
                                    </div>

                                    <p>Ejemplo: Bicicleta infantil con ruedines para niñ@s de 3 a 5 años</p>
                                </div>

                                <div class="row">
                                    <div class="col-sm-8 ">
                                        <div class="campos">
                                            <div class="selectdiv w-100">
                                                <label>
                                                    <select name="cars" id="buscar-soluciones" form="">
                                                        <option value="00" selected>Estado *</option>
                                                        <option value="01">A estrenar</option>
                                                        <option value="02">Como nuevo</option>
                                                        <option value="03">En buen estado</option>
                                                        <option value="04">En condiciones aceptables</option>
                                                        <option value="05">Lo ha dado todo</option>
                                                    </select>
                                                </label>
                                            </div><!-- selectdiv -->
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="campos">
                                            <div class="w-100">
                                                <input type="number" placeholder="Precio *" class="precio" min="1" max="9999">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="campos">
                                    <div class="w-100">
                                        <textarea name="comentarios" id="comentarios" cols="" rows="6" placeholder="Descripción *"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="campos">
                            <div class="avatar w-100">
                                <div class="subir-archivos">
                                    <div class="file-field input-field">
                                        <div class="file-path-wrapper">
                                            <input type="text" id="archivo" class="file-path validate">
                                        </div>
                                    
                                        <div class="btn icon">
                                            <span><i class="far fa-arrow-up-from-line"></i></span>
                                            <input type="file">
                                        </div>                                            
                                    </div>
                                </div>
                            </div>
                            
                            <p>[ Puede añadir hasta un máximo de 7 imágenes ]</p>
                        </div>

                        <div class="slick carrusel-nuevo-anuncio formulario slick-equal-height mt-40px mb-20px">
                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>
                                    
                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/moto.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/telefono.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/tabla.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/ventilador.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/cortacesped.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/paletero.jpg">
                                    </div>
                                </div>
                            </div>

                            <div class="slick-slide">
                                <div class="panel">
                                    <a href="#" class="btn md icon white eliminar"><i class="fas fa-xmark-large"></i></a>

                                    <div class="img">
                                        <img src="gestor/recursos/uploads/imagenes/anuncios/mochila.jpg">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex x-axis space-between spacing-10px nowrap py-20px">
                            <div>
                                
                            </div>

                            <div>
                                <p class="nowrap">* Obligatorio</p>
                            </div>
                        </div>

                        <hr class="big">

                        <div>
                            <p><small>Los datos que va a proporcionar para la utilización del presente servicio serán incorporados a un fichero automatizado de datos de carácter personal responsabilidad de QRads S.L. conforme a lo establecido en el artículo 4 de la Ley de Protección de Datos. El hecho de que facilite los datos solicitados supone su expreso consentimiento a la transferencia de sus datos al responsable del tratamiento, así como a lo estipulado en la política de protección de datos del presente website.</small></p>

                            <ul class="flex x-axis y-center space-between spacing-5px py-20px">
                                <li class="mb-30px">
                                    <label for="condiciones-privacidad" class="condiciones">
                                        <input type="checkbox" name="condiciones-privacidad" id="condiciones-privacidad" class="my-checkbox">
                                        <span>He leído y acepto los <a href="#">términos y condiciones</a></span>
                                    </label>
                                </li>
                                <li>
                                    <img src="style/img/recaptcha.png">
                                </li>
                            </ul>
                        </div>

                        <div class="flex x-axis">
                            <div>
                                <a href="#" class="btn solid"><span>GUARDAR</span></a>
                            </div>
                        </div><!-- flex -->
                    </form>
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