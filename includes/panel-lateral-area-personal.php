<div id="wrapper-panel-lateral-area-personal">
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

        <div class="flex x-axis x-center y-center py-15px" id="cerrar-panel">
			<a class="btn icon green" id="cerrar-panel-lateral-area-personal"><i class="fas fa-xmark-large"></i></a>
		</div>
    </div><!-- inner-panel -->
</div><!-- wrapper-panel-lateral -->