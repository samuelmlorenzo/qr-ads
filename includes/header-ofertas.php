<div id="header">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <img src="style/img/qrads.svg">
            </a>
        </div>

        <div class="extra">
            <form class="busqueda">
                <!--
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
                -->

                <div class="select-provincias">
                    <span class="btn outline green selectdiv" id="ver-provincias">
                        <span>PROVINCIA</span>
                    </span>

                    <ul class="provincias">
                        <li><a href="#">ÁLAVA</a></li>
                        <li><a href="#">GUIPÚZCOA</a></li>
                        <li><a href="#">VIZCAYA</a></li>
                    </ul>
                </div>

                <span class="btn icon green" id="ver-menu-lateral">
                    <i class="far fa-ellipsis-vertical"></i>
                </span>

                <span class="btn icon green" id="ver-busqueda-avanzada">
                    <div class="filter-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>
                </span>

                <!--
                    <span class="btn solid" id="ver-menu-lateral">
                        <span>MENÚ</span>
                    </span>
                -->
            </form>

            <?php $active = ''; include_once('includes/menu-secundario.php'); ?>

            <!--
                <ul class="idioma">
                    <li>
                        <a href="#">ES</a>
                        <ul>
                            <li><a href="#">EN</a></li>
                            <li><a href="#">FR</a></li>
                            <li><a href="#">DE</a></li>
                        </ul>
                    </li>
                </ul>

                <ul class="menu-picto">
                    <li><a class="buscar"><i class="las la-search"></i></a></li>
                    <li><a href="login.php" class="usuario"><i class="las la-user"></i></a></li>
                    <li><a href="#" class="favoritos"><i class="lar la-heart"></i></a></li>
                    <li><a href="tienda-online.php" class="carrito"><i class="las la-shopping-cart"></i></a></li>
                </ul>
            -->
        </div>
    </div>
</div>