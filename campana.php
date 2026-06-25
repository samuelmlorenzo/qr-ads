<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include_once('includes/head.php'); ?>
</head>


<body id="body">


<!-- HEADER
======================================================================================================= -->
<header>
    <?php $active = 'tiendas'; include_once('includes/header-ofertas.php'); ?>
</header>


<!-- BUSCADOR
======================================================================================================= -->
<?php include_once('includes/menu-lateral.php'); ?>
<?php include_once('includes/panel-lateral.php'); ?>


<!-- WRAPPER
======================================================================================================= -->
<main>
    <section class="tienda campana sm">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xxl-10 offset-xxl-1 col-lg-12 offset-lg-0">
                    <div class="ficha">
                        <div class="cabecera">
                            <div class="logo">
                                <img src="gestor/recursos/uploads/imagenes/home/logo-bm.jpg">
                            </div>
                            
                            <div class="empresa">
                                <h3 class="h5">Supermercados BM</h3>
                                <span class="categoria">ALIMENTACIÓN</span>
                            </div>
                        </div>

                        <div class="row contenido">
                            <div class="col-lg-5 col-md-6 mb-50px lg-mb-0px">
                                <div class="img">
                                    <img src="gestor/recursos/uploads/imagenes/tiendas/bm/01.jpg">
                                </div>
                            </div>

                            <div class="col-lg-7 lg-pl-50px">
                                <div class="info">
                                    <span class="fecha">Del 1 al 15 de julio</span>
                                    <h2 class="titulo">Ofertas en productos de temporada de frutería</h3>                                    
                                </div>

                                <div class="descripcion">
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam explicabo autem ex, provident iste totam iusto minima error soluta molestiae saepe culpa quo adipisci temporibus quidem animi natus iure pariatur.</p>
                                </div>

                                <div class="acciones">
                                    <ul class="flex x-axis spacing-10px item-mb-20px">
                                        <li>
                                            <a href="https://www.online.bmsupermercados.es/" class="btn" target="_blank"><span>Sitio web</span><i class="far fa-arrow-up-right"></i></a>
                                        </li>
                                        <li>
                                            <span class="btn" target="_blank"><span>Catálogo</span><i class="far fa-arrow-down-to-line"></i></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div><!-- ficha -->
                </div>
            </div>
        </div>
    </section>

    <section class="tienda sm">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xxl-10 offset-xxl-1 col-lg-12 offset-lg-0">
                    <div class="row">
                        <div class="col-lg-5 col-md-6 mb-50px md-mb-0px">                            
                            <h4 class="h4 mb-30px lg-mb-40px">Horario</h4>

                            <div class="panel gray">
                                <ul class="cols-2">
                                    <li>
                                        <strong>Monday</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Tuesday</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Wednesday</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Thursday</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Friday</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Saturay</strong>
                                    </li>
                                    <li>
                                        9:00 - 21:00
                                    </li>
                                </ul>
                                <ul class="cols-2">
                                    <li>
                                        <strong>Sunday</strong>
                                    </li>
                                    <li>
                                        Cerrado
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-7 col-md-6 lg-pl-50px md-pl-30px">
                            <h4 class="h4 mb-30px lg-mb-40px">Nuestras tiendas</h4>

                            <div class="map">
                                <div id="map"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tienda sm">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xxl-10 offset-xxl-1 col-lg-12 offset-lg-0">
                    <div class="row">
                        <div class="col-lg-5 col-md-6 mb-50px lg-mb-0px">
                            <h4 class="h4 mb-30px lg-mb-40px">Galería</h4>

                            <div class="slick carrusel-anuncio">
                                <div class="slick-slide">
                                    <img src="gestor/recursos/uploads/imagenes/tiendas/bm/01.jpg">
                                </div>

                                <div class="slick-slide">
                                    <img src="gestor/recursos/uploads/imagenes/tiendas/bm/02.jpg">
                                </div>

                                <div class="slick-slide">
                                    <img src="gestor/recursos/uploads/imagenes/tiendas/bm/03.jpg">
                                </div>

                                <div class="slick-slide">
                                    <img src="gestor/recursos/uploads/imagenes/tiendas/bm/04.jpg">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7 lg-pl-50px">
                            <h4 class="h4 mb-30px lg-mb-40px">Información de contacto</h4>

                            <div class="panel gray">
                                <ul class="info-contacto mb-0px">
                                    <li><i class="far fa-house-blank"></i><span>Carretera de Oiartzun s/n, Barrio de Ventas, 20305 Irún - Gipuzkoa</span></li>
                                    <li><i class="far fa-phone"></i><span>900 555 300</span></li>
                                    <li><i class="far fa-envelope"></i><a href="mailto:promociones@uvesco.com">promociones@uvesco.com</a></li>
                                    <li><i class="far fa-arrow-up-right"></i><a href="https://www.bmsupermercados.es/" target="_blank">www.bmsupermercados.es</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


<footer>
    <?php include_once('includes/footer.php'); ?>
</footer>


<!-- MÚLTPLES MARCADORES EN EL MAPAMUNDI
======================================================================================================= -->
<script src="//maps.google.com/maps/api/js?api=AIzaSyCnTqLi_fBHztxKEhn-7ztzyQ3zRbba49A&key=AIzaSyAhu8xbxSpWBN0s_3raGuh3ZQImRDx2k28" type="text/javascript"></script>

<script type="text/javascript">
 
    var locations = [
    ['<div class="infobox"><h5 class="strong">BM Pagola</h5><p>Paseo de la Sociedad Bascongada de los Amigos del País, s/n<br>20009 · Donostia-San Sebastián</p><p>943 26 51 05</p></div></div></div>', 43.2984983, -1.9919559, 1],
    ['<div class="infobox"><h5 class="strong">BM Etxadi</h5><p>Calle Borroto, 7<br>20018 · Donostia-San Sebastián</p><p>943 21 14 88</p></div></div></div>', 43.301588, -1.9895684, 2],
    ['<div class="infobox"><h5 class="strong">BM Antiguo</h5><p>Calle de la Escolta Real, 38, 40<br>20009 · Donostia-San Sebastián</p><p>943 21 94 56</p></div></div></div>', 43.3116817, -2.00047, 3],
    ];

    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 14,
        scrollwheel: false,
        navigationControl: true,
        mapTypeControl: false,
        streetViewControl: false,
        scaleControl: true,
        draggable: true,
        center: new google.maps.LatLng(43.3065201, -1.9930000),
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        styles: [
              {
                "elementType": "geometry",
                "stylers": [{"color": "#f2f2f2"}]
              },
              {
                "elementType": "labels.icon",
                "stylers": [{"visibility": "off"}]
              },
              {
                "elementType": "labels.text.fill",
                "stylers": [{"visibility": "on"}]
              },
              {
                "elementType": "labels.text.stroke",
                "stylers": [{"visibility": "on"}]
              },
              {
                "featureType": "administrative.land_parcel",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#0abde3"}]
              },
              {
                "featureType": "poi",
                "elementType": "geometry",
                "stylers": [{"color": "#eeeeee"}]
              },
              {
                "featureType": "poi",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#757575"}]
              },
              {
                "featureType": "poi.park",
                "elementType": "geometry",
                "stylers": [{"color": "#e5e5e5"}]
              },
              {
                "featureType": "poi.park",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#9e9e9e"}]
              },
              {
                "featureType": "road",
                "elementType": "geometry",
                "stylers": [{"color": "#ffffff"}]
              },
              {
                "featureType": "road.arterial",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#757575"}]
              },
              {
                "featureType": "road.highway",
                "elementType": "geometry",
                "stylers": [{"color": "#e3e3e3"}]
              },
              {
                "featureType": "road.highway",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#616161"}]
              },
              {
                "featureType": "road.local",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#9e9e9e"}]
              },
              {
                "featureType": "transit.line",
                "elementType": "geometry",
                "stylers": [{"color": "#e5e5e5"}]
              },
              {
                "featureType": "transit.station",
                "elementType": "geometry",
                "stylers": [{"color": "#eeeeee"}]
              },
              {
                "featureType": "water",
                "elementType": "geometry",
                "stylers": [{"color": "#ffffff"}]
              },
              {
              "featureType": "water",
              "elementType": "labels.text.fill",
              "stylers": [{color: "#515c6d"}]
            },
            {
              "featureType": "water",
              "elementType": "labels.text.stroke",
              "stylers": [{color: "#17263c"}]
            }
        ]
    });

    var infowindow = new google.maps.InfoWindow();

    var marker, i;

    for (i = 0; i < locations.length; i++) {  
  
        marker = new google.maps.Marker({ 
            position: new google.maps.LatLng(locations[i][1], locations[i][2]),
            map: map,
            icon: 'style/img/map-marker.svg'
        });

        google.maps.event.addListener(marker, 'click', (function(marker, i) {
            return function() {
              infowindow.setContent(locations[i][0]);
              infowindow.open(map, marker);
            }
        })(marker, i));
    }
</script>


</body>

</html>