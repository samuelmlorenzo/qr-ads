<div id="wrapper-menu-lateral" class="">
	<div class="inner-lateral">
        <div class="inner">
            <ul class="menu-iconos">
                <li>
                    <a href="index-campanas.php" <?php echo ($active == 'campanas')?'class="active"':'' ?>>
                        <i class="fal fa-tag"></i>
                        <span>CAMPAÑAS</span>
                    </a>
                </li>
                <li>
                    <a href="index-anuncios.php" <?php echo ($active == 'anuncios')?'class="active"':'' ?>>
                        <i class="fal fa-rectangle-ad"></i>
                        <span>ANUNCIOS</span>
                    </a>
                </li>
                <li>
                    <a href="index-tiendas.php" <?php echo ($active == 'tiendas')?'class="active"':'' ?>>
                        <i class="fal fa-store"></i>
                        <span>TIENDAS</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="flex x-axis x-center y-center py-15px" id="cerrar-panel">
            <a class="btn icon green" id="cerrar-menu-lateral"><i class="fas fa-xmark-large"></i></a>
        </div>
	</div><!-- inner-panel-lateral -->
</div><!-- wrapper-menu-lateral -->