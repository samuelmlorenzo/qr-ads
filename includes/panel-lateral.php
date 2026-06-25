<div id="wrapper-panel-lateral">
	<div class="inner-lateral">
		<div class="inner">
			<div class="accordion" id="accordion">
				<div class="card">
					<div class="card-header" id="filtro_01">
						<button class="btn btn-link arrow collapsed <?php echo ($active2 == 'alimentacion')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_01" aria-expanded="false" aria-controls="wrap_filtro_01" type="button">
							ALIMENTACIÓN
						</button>
					</div><!-- card-header -->

					<div id="wrap_filtro_01" class="collapse" aria-labelledby="filtro_01" data-bs-parent="#accordion">
						<div class="card-body">
							<ul>
								<!--<li><a class="active">TODAS<i class="far fa-times"></i></a></li>-->
								<li><a>VER TODO</a></li>
								<li><a>BEBIDAS</a></li>
								<li><a>CARNICERÍA</a></li>
								<li><a>CHARCUTERÍA</a></li>
								<li><a>LÁCTEOS</a></li>
								<li><a>PANADERÍA</a></li>
								<li><a>PESCADERÍA</a></li>
							</ul>
						</div>
					</div><!-- collapse -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header" id="filtro_02">
						<button class="btn btn-link arrow collapsed <?php echo ($active2 == 'deporte')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_02" aria-expanded="false" aria-controls="wrap_filtro_02" type="button">
							DEPORTE
						</button>
					</div><!-- card-header -->

					<div id="wrap_filtro_02" class="collapse" aria-labelledby="filtro_02" data-bs-parent="#accordion">
						<div class="card-body">
							<ul>
								<li><a>VER TODO</a></li>
								<li><a>LOREM</a></li>
								<li><a>IPSUM</a></li>
								<li><a>DOLOR</a></li>
								<li><a>SIT AMET</a></li>
								<li><a>CONSECTETUR</a></li>
							</ul>
						</div>
					</div><!-- collapse -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header" id="filtro_03">
						<button class="btn btn-link arrow collapsed <?php echo ($active2 == 'electronica')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_03" aria-expanded="false" aria-controls="wrap_filtro_03" type="button">
						ELECTRÓNICA
						</button>
					</div><!-- card-header -->

					<div id="wrap_filtro_03" class="collapse" aria-labelledby="filtro_03" data-bs-parent="#accordion">
						<div class="card-body">
							<ul>
								<li><a href="categoria.php" <?php echo ($active3 == 'electronica')?'class="active"':'' ?>>VER TODO<i class="far fa-times"></i></a></li>
								<li><a>LOREM</a></li>
								<li><a>IPSUM</a></li>
								<li><a>DOLOR</a></li>
								<li><a>SIT AMET</a></li>
								<li><a>CONSECTETUR</a></li>
							</ul>
						</div>
					</div><!-- collapse -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header" id="filtro_04">
						<button class="btn btn-link arrow collapsed <?php echo ($active2 == 'moda')?'active':'' ?>" data-bs-toggle="collapse" data-bs-target="#wrap_filtro_04" aria-expanded="false" aria-controls="wrap_filtro_04" type="button">
							MODA
						</button>
					</div><!-- card-header -->

					<div id="wrap_filtro_04" class="collapse" aria-labelledby="filtro_04" data-bs-parent="#accordion">
						<div class="card-body">
							<ul>
								<li><a>VER TODO</a></li>
								<li><a>LOREM</a></li>
								<li><a>IPSUM</a></li>
								<li><a>DOLOR</a></li>
								<li><a>SIT AMET</a></li>
								<li><a>CONSECTETUR</a></li>
							</ul>
						</div>
					</div><!-- collapse -->
				</div><!-- card -->

				<div class="card">
					<div class="card-header" id="filtro_05">
						<button class="btn btn-link <?php echo ($active2 == 'otros')?'active':'' ?>" type="button">
							OTROS
						</button>
					</div><!-- card-header -->
				</div><!-- card -->
			</div>
		</div>

		<div class="flex x-axis x-center y-center py-15px" id="cerrar-panel">
			<a class="btn icon green" id="cerrar-busqueda-avanzada"><i class="fas fa-xmark-large"></i></a>
		</div>
	</div><!-- inner-panel -->
</div><!-- wrapper-panel-lateral -->