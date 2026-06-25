<div id="wrapper-panel-lateral">
	<div class="inner-lateral">
		<div class="inner">
			<div class="accordion" id="accordion">
                <div class="card">
                    <div class="card-header">
                        <button class="btn btn-link <?php echo ($active2 == 'datos')?'active':'' ?>" type="button">
                            DATOS PERSONALES
                        </button>
                    </div><!-- card-header -->
                </div><!-- card -->

                <div class="card">
					<div class="card-header" id="filtro_01">
						<button class="btn btn-link arrow collapsed <?php echo ($active2 == 'anuncios')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_01" aria-expanded="false" aria-controls="wrap_filtro_01" type="button">
							MIS ANUNCIOS
						</button>
					</div><!-- card-header -->

					<div id="wrap_filtro_01" class="collapse" aria-labelledby="filtro_01" data-bs-parent="#accordion">
						<div class="card-body">
							<ul>
								<!--<li><a class="active">TODAS<i class="far fa-times"></i></a></li>-->
								<li><a class="<?php echo ($active4 == 'anuncios-nuevo')?'active':'' ?>">NUEVO ANUNCIO</a></li>
								<li><a class="<?php echo ($active4 == 'anuncios-gestionar')?'active':'' ?>">GESTIONAR MIS ANUNCIOS</a></li>
							</ul>
						</div>
					</div><!-- collapse -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header">
						<button class="btn btn-link <?php echo ($active2 == 'favoritos')?'active':'' ?>" type="button">
							MIS FAVORITOS
						</button>
					</div><!-- card-header -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header">
						<button class="btn btn-link <?php echo ($active2 == 'mensajes')?'active':'' ?>" type="button">
							MENSAJES
						</button>
					</div><!-- card-header -->
				</div><!-- card -->
			</div>
		</div>
	</div><!-- inner-panel -->
</div><!-- wrapper-panel-lateral -->