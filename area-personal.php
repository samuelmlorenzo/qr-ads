<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active2 = 'datos'; include_once('includes/header-area-personal.php'); ?>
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
                <div class="col-xl-3 xl-pr-30px xxl-pr-75px mb-75px xl-mb-0px wrapper-navegacion datos-personales">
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
                                                        <a href="area-personal-gestionar.php" class="<?php echo ($active4 == 'anuncios-gestionar')?'active':'' ?>">GESTIONAR MIS ANUNCIOS</a>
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
                                                MIS FAVORITOS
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
                    <form>
                        <h2 class="h4 mb-30px lg-mb-40px">Información personal</h2>

                        <div class="campos">
                            <div>
                                <input type="text" placeholder="Nombre *" value="Jon" class="error">
                            </div>

                            <div>
                                <input type="text" placeholder="Apellidos *" value="López Aguado">
                            </div>

                            <div>
                                <input type="email" placeholder="Email *" value="jonlopezaguado@gmail.com" disabled>
                            </div>

                            <div>
                                <input type="number" placeholder="Teléfono *" value="943943943">
                            </div>

                            <div class="selectdiv">
                                <label>
                                    <select name="cars" id="provincia" form="">
                                        <option value="00">Provincia *</option>
                                        <option value="01">Araba</option>
                                        <option value="02" selected>Gipuzkoa</option>
                                        <option value="03">Bizkaia</option>
                                    </select>
                                </label>
                            </div><!-- selectdiv -->  
                            
                            <div class="selectdiv">
                                <label>
                                    <select name="cars" id="poblacion" form="">
                                        <option value="00">Población *</option>
                                        <option value="01">Abaltzisketa</option>
                                        <option value="02">Aduna</option>
                                        <option value="03">Aizarnazabal</option>
                                        <option value="04">Albiztur</option>
                                        <option value="05">Alegia</option>
                                        <option value="06">Alkiza</option>
                                        <option value="07">Altzaga</option>
                                        <option value="08">Altzo</option>
                                        <option value="09">Amezketa</option>
                                        <option value="10" selected>Andoain</option>
                                    </select>
                                </label>
                            </div><!-- selectdiv -->                                

                            <div class="avatar w-100">
                                <div class="img"><img src="gestor/recursos/uploads/imagenes/avatar.png"></div>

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

                            <p>[ Puede actualizar la imagen para el avatar de su perfil de usuario ]</p>
                        </div><!-- campos -->

                        <div class="flex x-axis space-between spacing-10px py-20px">
                            <div>
                                <p class="error">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>

                            <div>
                                <p class="nowrap">* Obligatorio</p>
                            </div>
                        </div>

                        <div class="flex x-axis">
                            <div>
                                <a href="#" class="btn solid disabled"><span>GUARDAR</span></a>
                            </div>
                        </div>
                    </form>

                    <hr class="big">

                    <form>
                        <div>
                            <h2 class="h4 mb-30px lg-mb-40px">Cambiar contraseña</h2>

                            <div class="campos">
                                <p class="px-10px">Recuerde que su contraseña debe contener un mínimo de 6 caracteres, incluyendo letras y números.</p>

                                <div>
                                    <input type="password" placeholder="Contraseña *" value="8croquetas">
                                </div>

                                <div>
                                    <input type="password" placeholder="Repetir contraseña *" value="8croquetas">
                                </div>
                            </div><!-- campos -->

                            <div class="flex x-axis space-between spacing-10px py-20px">
                                <div>
                                    
                                </div>

                                <div>
                                    <p class="nowrap">* Obligatorio</p>
                                </div>
                            </div>

                            <div class="flex x-axis">
                                <div>
                                    <a href="#" class="btn solid"><span>GUARDAR</span></a>
                                </div>
                            </div><!-- flex -->
                        </div>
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