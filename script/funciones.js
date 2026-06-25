/**
*	Fichero javascript que contiene la mayoría del código JS de la web.
*/


/**
*	LOCK SCREEN ORIENTATION
=========================================================================================
*/
$(document).ready(function () {
	screen.orientation.lock('portrait-primary');
});

/**
*	SMOOTH SCROLLING
=========================================================================================
*/
$(document).ready(function () {
	var width = $(window).outerWidth();

	if (width > 991) {
		var identificador = "#header";
		var margen = 0;
	} else {
		var identificador = "#head-mobile";
		var margen = 0;
	}

	$("a[href*='#'].scrolling").click(function () {
		$("html, body").removeClass("no-scroll");
		if (
			window.location.pathname.replace("/^//", "") ==
			this.pathname.replace("/^//", "") &&
			window.location.hostname == this.hostname
		) {
			var $target = $(this.hash);
			$target =
				($target.length && $target) ||
				$("[name=" + this.hash.slice(1) + "]");
			if ($target.length) {
				var alturaHeader = 0;
				alturaHeader = $(identificador).outerHeight() + margen;
				var targetOffset = $target.offset().top - 80;
				$("html,body").animate({ scrollTop: targetOffset }, 0);
				return false;
			}
		}
	});
});


/**
*	NAVEGANDO
==========================================================================================
*/
$(window).scroll(function () {
	var height = $(window).scrollTop();

	if (height > 80) {
		$("body").addClass("navegando");
	} else {
		$("body").removeClass("navegando");
	}
});


/**
*	OCULTAR/MOSTRAR FRANJA BÚSQUEDA MOBILE
==========================================================================================

$(document).ready(function () {
	$("#filter-icon").click(function () {
		$(this).toggleClass("on");
		$("#filter-mobile-wrapper").toggleClass("on");
	});
});
*/


/**
*	BOTÓN FILTER ICON
==========================================================================================

$(document).ready(function () {
	$(".filter-icon").click(function () {
		$(this).toggleClass("on");
	});
});
*/


/**
*	BUSCADOR ============================================================================
*/
// BORRRAR ETIQUETAS SELECCIONADAS EN LA BÚSQUEDA
$(document).ready(function () {
	$(".btn.borrar span").click(function () {
		$(this).parent().css("display", "none");
	});
});

$(function () {
	$(document).on("click", ".card-body ul li", function () {
		var id = $(this).parents(".collapse").attr("id");
		$("#" + id).collapse('toggle');
	});
});


/**
*	MOSTRAR PANELES LATERALES
==========================================================================================
*/
$(document).ready(function () {
	$("#ver-busqueda-avanzada").click(function () {
		if ($(this).hasClass("active")) {
			$('#ver-busqueda-avanzada').removeClass("active");
			$("#ver-busqueda-avanzada .filter-icon").removeClass("active");
			$("body").removeClass("lateral");
			$("html").removeClass("no-scroll");
			$("body").removeClass("buscador-visible");
			$("#wrapper-panel-lateral").removeClass("visible");
		} else {
			$(this).addClass("active");
			$("#ver-busqueda-avanzada .filter-icon").addClass("active");
			$("#ver-menu-lateral").removeClass("active");
			$("body").addClass("lateral");
			$("html").addClass("no-scroll");
			$("body").addClass("buscador-visible");
			$("#wrapper-panel-lateral").addClass("visible");
			$("#wrapper-menu-lateral").removeClass("visible");
		}
	});

	$("#cerrar-busqueda-avanzada").click(function () {
		$("#ver-busqueda-avanzada").trigger('click');
	});
});

$(document).ready(function () {
	$("#ver-busqueda-avanzada-anuncios").click(function () {
		if ($(this).hasClass("active")) {
			$('#ver-busqueda-avanzada-anuncios').removeClass("active");
			$("#ver-busqueda-avanzada-anuncios .filter-icon").removeClass("active");
			$("body").removeClass("lateral");
			$("html").removeClass("no-scroll");
			$("body").removeClass("buscador-visible");
			$("#wrapper-panel-lateral-anuncios").removeClass("visible");
		} else {
			$(this).addClass("active");
			$("#ver-busqueda-avanzada-anuncios .filter-icon").addClass("active");
			$("#ver-menu-lateral").removeClass("active");
			$("body").addClass("lateral");
			$("html").addClass("no-scroll");
			$("body").addClass("buscador-visible");
			$("#wrapper-panel-lateral-anuncios").addClass("visible");
			$("#wrapper-menu-lateral").removeClass("visible");
		}
	});

	$("#cerrar-busqueda-avanzada").click(function () {
		$("#ver-busqueda-avanzada-anuncios").trigger('click');
	});
});

$(document).ready(function () {
	$("#ver-menu-lateral").click(function () {
		if ($(this).hasClass("active")) {
			$('#ver-menu-lateral').removeClass("active");
			$("body").removeClass("lateral");
			$("html").removeClass("no-scroll");
			$("body").removeClass("buscador-visible");
			$("#wrapper-menu-lateral").removeClass("visible");
		} else {
			$(this).addClass("active");
			$("#ver-busqueda-avanzada").removeClass("active");
			$("#ver-busqueda-avanzada-anuncios").removeClass("active");
			$("#ver-busqueda-avanzada .filter-icon").removeClass("active");
			$("body").addClass("lateral");
			$("html").addClass("no-scroll");
			$("body").addClass("buscador-visible");
			$("#wrapper-menu-lateral").addClass("visible");
			$("#wrapper-panel-lateral").removeClass("visible");
			$("#wrapper-panel-lateral-anuncios").removeClass("visible");
		}
	});

	$("#cerrar-menu-lateral").click(function () {
		$('#ver-menu-lateral').trigger('click');
	});
});

$(document).ready(function () {
	$("#ver-menu-area-personal").click(function () {
		$(this).toggleClass("active");
		$("body").toggleClass("lateral");
		$("html").toggleClass("no-scroll");
		$("body").toggleClass("buscador-visible");
		$("#ver-menu-area-personal .filter-icon").toggleClass("active");
		$("#wrapper-panel-lateral-area-personal").toggleClass("visible");
	});

	$("#cerrar-panel-lateral-area-personal").click(function () {
		$('#ver-menu-area-personal').trigger('click');
	});
});


/**
*	DESPLEGABLE PROVINCIAS
==========================================================================================
*/
$(document).ready(function () {
	$("[id^='ver-provincias']").click(function () {
		var parent = $(this);
		var ul = parent.siblings('ul');

		ul.toggleClass("active");
		ul.find("li").click(function () {
			parent.text($(this).text());
		});
	});

	$(document).on('click', function (event) {
		if (!$(event.target).closest("[id^='ver-provincias']").length) {
			$("[id^='ver-provincias']").siblings("ul.active").removeClass("active");
		}
		if (!$(event.target).closest("#ver-menu-secundario").length) {
			$("#ver-menu-secundario").siblings("div.active").removeClass("active");
		}
	});
});


/**
*	MENÚ SECUNDARIO
==========================================================================================
*/
$(document).ready(function () {
	if (isTouchDevice()) {
		$(".wrapper-menu-secundario").click(function (e) {
			$(this).find("i").toggleClass("fa-xmark-large");
			$("#menu-secundario").toggleClass("active");
		});
	} else {
		$(".wrapper-menu-secundario").click(function () {
			$(this).toggleClass("active");
			$("#menu-secundario").toggleClass("active");
		});
	}

	function isTouchDevice() {
		return 'ontouchstart' in window || navigator.maxTouchPoints;
	}
});


/**
*	PANEL CP
==========================================================================================
*/
$(document).ready(function () {
	$("#cerrar-panel-cp").click(function () {
		$("#panel-cp").addClass("off");
	});
});


/**
*	FANCYBOX
==========================================================================================
*/
$(document).ready(function () {
	$("[data-fancybox]").fancybox({
		// Close existing modals
		// Set this to false if you do not need to stack multiple instances
		closeExisting: false,

		// Enable infinite gallery navigation
		loop: false,

		// Horizontal space between slides
		gutter: 50,

		// Enable keyboard navigation
		keyboard: true,

		// Should display navigation arrows at the screen edges
		arrows: true,

		// Should display counter at the top left corner
		infobar: true,

		// Should display close button (using `btnTpl.smallBtn` template) over the content
		// Can be true, false, "auto"
		// If "auto" - will be automatically enabled for "html", "inline" or "ajax" items
		smallBtn: "auto",

		// Should display toolbar (buttons at the top)
		// Can be true, false, "auto"
		// If "auto" - will be automatically hidden if "smallBtn" is enabled
		toolbar: "auto",

		// What buttons should appear in the top right corner.
		// Buttons will be created using templates from `btnTpl` option
		// and they will be placed into toolbar (class="fancybox-toolbar"` element)
		buttons: [
			"zoom",
			//"share",
			//"slideShow",
			"fullScreen",
			//"download",
			//"thumbs",
			"close",
		],

		// Detect "idle" time in seconds
		idleTime: 3,

		// Disable right-click and use simple image protection for images
		protect: false,

		// Shortcut to make content "modal" - disable keyboard navigtion, hide buttons, etc
		modal: false,

		image: {
			// Wait for images to load before displaying
			//   true  - wait for image to load and then display;
			//   false - display thumbnail and load the full-sized image over top,
			//           requires predefined image dimensions (`data-width` and `data-height` attributes)
			preload: true,
		},

		ajax: {
			// Object containing settings for ajax request
			settings: {
				// This helps to indicate that request comes from the modal
				// Feel free to change naming
				data: {
					fancybox: true,
				},
			},
		},

		iframe: {
			// Iframe template
			tpl: '<iframe id="fancybox-frame{rnd}" name="fancybox-frame{rnd}" class="fancybox-iframe" frameborder="0" vspace="0" hspace="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen allowtransparency="true" src=""></iframe>',

			// Preload iframe before displaying it
			// This allows to calculate iframe content width and height
			// (note: Due to "Same Origin Policy", you can't get cross domain data).
			preload: true,

			// Custom CSS styling for iframe wrapping element
			// You can use this to set custom iframe dimensions
			css: {},

			// Iframe tag attributes
			attr: {
				scrolling: "auto",
			},
		},

		// For HTML5 video only
		video: {
			tpl:
				'<video class="fancybox-video" controls controlsList="nodownload">' +
				'<source src="{{src}}" type="{{format}}" />' +
				"Your browser doesn't support HTML5 video" +
				"</video>",
			format: "", // custom video format
			autoStart: true,
		},

		// Default content type if cannot be detected automatically
		defaultType: "image",

		// Open/close animation type
		// Possible values:
		//   false            - disable
		//   "zoom"           - zoom images from/to thumbnail
		//   "fade"
		//   "zoom-in-out"
		//
		animationEffect: "zoom",

		// Duration in ms for open/close animation
		animationDuration: 300,

		// Should image change opacity while zooming
		// If opacity is "auto", then opacity will be changed if image and thumbnail have different aspect ratios
		zoomOpacity: "auto",

		// Transition effect between slides
		//
		// Possible values:
		//   false            - disable
		//   "fade'
		//   "slide'
		//   "circular'
		//   "tube'
		//   "zoom-in-out'
		//   "rotate'
		//
		transitionEffect: "fade",

		// Duration in ms for transition animation
		transitionDuration: 500,

		// Custom CSS class for slide element
		slideClass: "",

		// Custom CSS class for layout
		baseClass: "",

		// Base template for layout
		baseTpl:
			'<div class="fancybox-container" role="dialog" tabindex="-1">' +
			'<div class="fancybox-bg"></div>' +
			'<div class="fancybox-inner">' +
			'<div class="fancybox-infobar">' +
			"<span data-fancybox-index></span>&nbsp;/&nbsp;<span data-fancybox-count></span>" +
			"</div>" +
			'<div class="fancybox-toolbar">{{buttons}}</div>' +
			'<div class="fancybox-navigation">{{arrows}}</div>' +
			'<div class="fancybox-stage"></div>' +
			'<div class="fancybox-caption"></div>' +
			"</div>" +
			"</div>",

		// Loading indicator template
		spinnerTpl: '<div class="fancybox-loading"></div>',

		// Error message template
		errorTpl: '<div class="fancybox-error"><p>{{ERROR}}</p></div>',

		btnTpl: {
			download:
				'<a download data-fancybox-download class="fancybox-button fancybox-button--download" title="{{DOWNLOAD}}" href="javascript:;">' +
				'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M18.62 17.09V19H5.38v-1.91zm-2.97-6.96L17 11.45l-5 4.87-5-4.87 1.36-1.32 2.68 2.64V5h1.92v7.77z"/></svg>' +
				"</a>",

			zoom:
				'<button data-fancybox-zoom class="fancybox-button fancybox-button--zoom" title="{{ZOOM}}">' +
				'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M18.7 17.3l-3-3a5.9 5.9 0 0 0-.6-7.6 5.9 5.9 0 0 0-8.4 0 5.9 5.9 0 0 0 0 8.4 5.9 5.9 0 0 0 7.7.7l3 3a1 1 0 0 0 1.3 0c.4-.5.4-1 0-1.5zM8.1 13.8a4 4 0 0 1 0-5.7 4 4 0 0 1 5.7 0 4 4 0 0 1 0 5.7 4 4 0 0 1-5.7 0z"/></svg>' +
				"</button>",

			close:
				'<button data-fancybox-close class="fancybox-button fancybox-button--close" title="{{CLOSE}}">' +
				//'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 10.6L6.6 5.2 5.2 6.6l5.4 5.4-5.4 5.4 1.4 1.4 5.4-5.4 5.4 5.4 1.4-1.4-5.4-5.4 5.4-5.4-1.4-1.4-5.4 5.4z"/></svg>' +
				'<i class="fa-regular fa-xmark"></i>' +
				"</button>",

			// Arrows
			arrowLeft:
				'<a data-fancybox-prev class="fancybox-button fancybox-button--arrow_left" title="{{PREV}}" href="javascript:;">' +
				//'<svg viewBox="0 0 40 40">' +
				//'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M11.28 15.7l-1.34 1.37L5 12l4.94-5.07 1.34 1.38-2.68 2.72H19v1.94H8.6z"/></svg>' +
				//"</svg>" +
				'<i class="las la-angle-left"></i>' +
				"</a>",

			arrowRight:
				'<a data-fancybox-next class="fancybox-button fancybox-button--arrow_right" title="{{NEXT}}" href="javascript:;">' +
				//'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M15.4 12.97l-2.68 2.72 1.34 1.38L19 12l-4.94-5.07-1.34 1.38 2.68 2.72H5v1.94z"/></svg>' +
				'<i class="las la-angle-right"></i>' +
				"</a>",

			// This small close button will be appended to your html/inline/ajax content by default,
			// if "smallBtn" option is not set to false
			smallBtn:
				'<button type="button" data-fancybox-close class="fancybox-button fancybox-close-small" title="{{CLOSE}}">' +
				//'<svg xmlns="http://www.w3.org/2000/svg" version="1" viewBox="0 0 24 24"><path d="M13 12l5-5-1-1-5 5-5-5-1 1 5 5-5 5 1 1 5-5 5 5 1-1z"/></svg>' +
				'<i class="fa-regular fa-xmark"></i>' +
				"</button>",
		},

		// Container is injected into this element
		parentEl: "body",

		// Hide browser vertical scrollbars; use at your own risk
		hideScrollbar: true,

		// Focus handling
		// ==============

		// Try to focus on the first focusable element after opening
		autoFocus: true,

		// Put focus back to active element after closing
		backFocus: true,

		// Do not let user to focus on element outside modal content
		trapFocus: true,

		// Module specific options
		// =======================

		fullScreen: {
			autoStart: false,
		},

		// Set `touch: false` to disable panning/swiping
		touch: false,

		// Hash value when initializing manually,
		// set `false` to disable hash change
		hash: null,

		// Customize or add new media types
		// Example:
		/*
		media : {
		youtube : {
			params : {
			autoplay : 0
			}
		}
		}
	*/
		media: {},

		slideShow: {
			autoStart: false,
			speed: 3000,
		},

		thumbs: {
			autoStart: false, // Display thumbnails on opening
			hideOnClose: true, // Hide thumbnail grid when closing animation starts
			parentEl: ".fancybox-container", // Container is injected into this element
			axis: "y", // Vertical (y) or horizontal (x) scrolling
		},

		// Use mousewheel to navigate gallery
		// If 'auto' - enabled for images only
		wheel: "auto",

		// Callbacks
		//==========

		// See Documentation/API/Events for more information
		// Example:
		/*
		afterShow: function( instance, current ) {
		console.info( 'Clicked element:' );
		console.info( current.opts.$orig );
		}
	*/

		onInit: $.noop, // When instance has been initialized

		beforeLoad: $.noop, // Before the content of a slide is being loaded
		afterLoad: $.noop, // When the content of a slide is done loading

		beforeShow: $.noop, // Before open animation starts
		afterShow: $.noop, // When content is done loading and animating

		beforeClose: $.noop, // Before the instance attempts to close. Return false to cancel the close.
		afterClose: $.noop, // After instance has been closed

		onActivate: $.noop, // When instance is brought to front
		onDeactivate: $.noop, // When other instance has been activated

		// Interaction
		// ===========

		// Use options below to customize taken action when user clicks or double clicks on the fancyBox area,
		// each option can be string or method that returns value.
		//
		// Possible values:
		//   "close"           - close instance
		//   "next"            - move to next gallery item
		//   "nextOrClose"     - move to next gallery item or close if gallery has only one item
		//   "toggleControls"  - show/hide controls
		//   "zoom"            - zoom image (if loaded)
		//   false             - do nothing

		// Clicked on the content
		clickContent: function (current, event) {
			return current.type === "image" ? "zoom" : false;
		},

		// Clicked on the slide
		clickSlide: "close",

		// Clicked on the background (backdrop) element;
		// if you have not changed the layout, then most likely you need to use `clickSlide` option
		clickOutside: "close",

		// Same as previous two, but for double click
		dblclickContent: false,
		dblclickSlide: false,
		dblclickOutside: false,

		// Custom options when mobile device is detected
		// =============================================

		mobile: {
			idleTime: false,
			clickContent: function (current, event) {
				return current.type === "image" ? "toggleControls" : false;
			},
			clickSlide: function (current, event) {
				return current.type === "image" ? "toggleControls" : "close";
			},
			dblclickContent: function (current, event) {
				return current.type === "image" ? "zoom" : false;
			},
			dblclickSlide: function (current, event) {
				return current.type === "image" ? "zoom" : false;
			},
		},

		// Internationalization
		// ====================

		lang: "es",
		i18n: {
			en: {
				CLOSE: "Close",
				NEXT: "Next",
				PREV: "Previous",
				ERROR: "The requested content cannot be loaded. <br/> Please try again later.",
				PLAY_START: "Start slideshow",
				PLAY_STOP: "Pause slideshow",
				FULL_SCREEN: "Full screen",
				THUMBS: "Thumbnails",
				DOWNLOAD: "Download",
				SHARE: "Share",
				ZOOM: "Zoom",
			},
			de: {
				CLOSE: "Schliessen",
				NEXT: "Weiter",
				PREV: "Zurück",
				ERROR: "Die angeforderten Daten konnten nicht geladen werden. <br/> Bitte versuchen Sie es später nochmal.",
				PLAY_START: "Diaschau starten",
				PLAY_STOP: "Diaschau beenden",
				FULL_SCREEN: "Vollbild",
				THUMBS: "Vorschaubilder",
				DOWNLOAD: "Herunterladen",
				SHARE: "Teilen",
				ZOOM: "Maßstab",
			},
			es: {
				CLOSE: "Cerrar",
				NEXT: "Siguiente",
				PREV: "Anterior",
				ERROR: "No se puede cargar el contenido solicitado. <br/> Por favor intente de nuevo.",
				PLAY_START: "Inicias diapositivas",
				PLAY_STOP: "Pausar diapositivas",
				FULL_SCREEN: "Pantalla completa",
				THUMBS: "Miniaturas",
				DOWNLOAD: "Descargar",
				SHARE: "Compartir",
				ZOOM: "Zoom",
			},
		},
	});
});


/**
*	SLICK SLIDER
==========================================================================================
*/
$(document).ready(function () {
	setTimeout(function () {
		$("#overlay").fadeOut(1000);
	}, 750);
});

$(function () {
	setTimeout(function () {
		$('.slick.hero-inner').slick({
			autoplay: true,
			autoplaySpeed: 3000,
			infinite: true,
			speed: 600,
			fade: true,
			cssEase: 'ease-out',
			arrows: false,
			dots: false,
			pauseOnHover: false,
			pauseOnDotsHover: false,
			draggable: true,
			mobileFirst: true,
			slidesToShow: 1,
			slidesToScroll: 1
		});

		$('.slick.hero').slick({
			autoplay: true,
			autoplaySpeed: 4000,
			infinite: true,
			speed: 500,
			fade: true,
			cssEase: 'ease',
			arrows: false,
			dots: true,
			pauseOnDotsHover: false,
			draggable: true,
			mobileFirst: true,
			slidesToShow: 1,
			slidesToScroll: 1
		});

		$('.slick.carrusel').slick({
			autoplay: false,
			autoplaySpeed: 4000,
			infinite: false,
			speed: 500,
			fade: false,
			cssEase: 'ease',
			arrows: true,
			dots: false,
			pauseOnHover: false,
			pauseOnFocus: false,
			draggable: true,
			edgeFriction: 0.15,
			mobileFirst: true,
			variableWidth: false,
			swipeToSlide: true,
			responsive: [
				{
					breakpoint: 1599,
					settings: {
						slidesToShow: 3,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 1199,
					settings: {
						slidesToShow: 3,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 991,
					settings: {
						slidesToShow: 2,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 767,
					settings: {
						slidesToShow: 2,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 575,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 300,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				}
			]
		});

		$('.slick.carrusel-anuncio').slick({
			autoplay: false,
			autoplaySpeed: 4000,
			infinite: false,
			speed: 500,
			fade: false,
			cssEase: 'ease',
			arrows: false,
			dots: true,
			pauseOnHover: false,
			pauseOnFocus: false,
			draggable: true,
			edgeFriction: 0.15,
			mobileFirst: true,
			variableWidth: false,
			swipeToSlide: true,
			responsive: [
				{
					breakpoint: 1599,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 1199,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 991,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 767,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 575,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				},
				{
					breakpoint: 300,
					settings: {
						slidesToShow: 1,
						//slidesToScroll: 1
					}
				}
			]
		});

		$('.slick.carrusel-nuevo-anuncio').slick({
			autoplay: false,
			autoplaySpeed: 4000,
			infinite: false,
			speed: 500,
			fade: false,
			cssEase: 'ease',
			arrows: false,
			dots: true,
			pauseOnHover: false,
			pauseOnFocus: false,
			draggable: true,
			edgeFriction: 0.15,
			mobileFirst: true,
			variableWidth: false,
			swipeToSlide: true,
			responsive: [
				{
					breakpoint: 1599,
					settings: {
						slidesToShow: 4,
					}
				},
				{
					breakpoint: 1199,
					settings: {
						slidesToShow: 4,
					}
				},
				{
					breakpoint: 991,
					settings: {
						slidesToShow: 3,
					}
				},
				{
					breakpoint: 767,
					settings: {
						slidesToShow: 3,
					}
				},
				{
					breakpoint: 575,
					settings: {
						slidesToShow: 2,
					}
				},
				{
					breakpoint: 300,
					settings: {
						slidesToShow: 1,
					}
				}
			]
		});
	}, 750);
});


/**
*	INPUT CHARACTER COUNTER
==========================================================================================
*/
$(function () {
	$(document).on("input", ".counter [data-contador]", function (e) {
		var dataInput = $(this).data("contador");
		var dataMax = $(this).data("max");
		var restantes = dataMax - $(this).val().length;

		if (restantes >= 0) {
			$(this).siblings("span[data-total='" + dataInput + "']").text(restantes);
		} else {
			e.preventDefault();
			$(this).val($(this).val().substr(0, dataMax));
			return false;
		}
	});
});


/**
*	FAVORITOS
==========================================================================================
*/
$(document).ready(function () {
	$(document).on('click', ".favorito", function (e) {
		e.preventDefault();
		$(this).toggleClass("active");
	});
});

$(document).ready(function () {
	$(document).on('click', ".guardar-favorito", function (e) {
		e.preventDefault();
		$('.favorito').toggleClass("active");
	});
});

$(document).ready(function () {
	$(document).on('click', ".reservado", function (e) {
		e.preventDefault();
	});
});