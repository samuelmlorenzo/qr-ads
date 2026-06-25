<div id="header">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <img src="style/img/qrads.svg">
            </a>
        </div>

        <div class="extra">
            <?php if (!$ocultar_menu || $ocultar_menu !== true) { ?>
                <span class="btn icon green" id="ver-menu-area-personal">
                    <div class="filter-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>
                </span>
            <?php } ?>

            <?php $active = '';
            include_once('includes/menu-secundario.php'); ?>
        </div>
    </div>
</div>