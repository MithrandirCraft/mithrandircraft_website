<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<link rel="shortcut icon" href="/assets/img/favicon.ico" />
	<title>mithrandircraft.es</title>

	<meta name="description" content="Servidor de minecraft survival pvp, pve y rpg, con minijuegos. Network española.">
	<link href="/assets/css/minimal.css" rel="stylesheet">
	<link rel="stylesheet" href="/assets/css/light.css" />
	<link rel="stylesheet" href="/assets/css/rrssb.css" />	

<script>
function startTime() {
    var today=new Date();
    var h=today.getHours();
    var m=today.getMinutes();
    var s=today.getSeconds();
    m = checkTime(m);
    s = checkTime(s);
    document.getElementById('txt').innerHTML = h+":"+m+":"+s;
    var t = setTimeout(function(){startTime()},500);
}

function checkTime(i) {
    if (i<10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}
</script>
<a href="#" class="top">&uarr;</a>
<body  onload="startTime()">
<div class="container">
	<a name="top"></a>
	<header style="margin-bottom:50px;">
		<div class="float-right">
		</div>
		<div class="row"><div class="col-12"><a href="http://www.mithrandircraft.es"><img class="center" src="/assets/img/BannerWeb.png"></a></div></div>
			<div class="row"><div class="col-12">
				<nav role='navigation' class="menu">
				  <ul>
					<li><a href="/" class="text-center"><img class="center" src="/assets/img/iconosbarra/indice.png">Inicio</a></li>
					<li><a href="#" class="text-center"><img class="center" src="/assets/img/iconosbarra/informacion.png">Info </a>
					  <ul>
						<li><a href="/informacion" class="text-center"><img class="center" src="/assets/img/iconosbarra/informacion.png">Info</a></li>
						<li><a href="/comojugar" class="text-center"><img class="center" src="/assets/img/iconosbarra/comojugar.png">Como Jugar</a></li>
						<li><a href="/staff" class="text-center"><img class="center" src="/assets/img/iconosbarra/staff.png">Staff</a></li>
					  </ul>
					</li>
					<li><a href="/normas" class="text-center"><img class="center" src="/assets/img/iconosbarra/normas.png">Normas</a></li>					
					<li><a href="#" class="text-center"><img class="center" src="/assets/img/iconosbarra/catalogos.png">Catalogos</a>
					  <ul>
						<li><a href="/comandos" class="text-center"><img class="center" src="/assets/img/iconosbarra/comandos.png">Comandos</a></li>
                        <li><a href="/economia" class="text-center"><img class="center" src="/assets/img/iconosbarra/economia.png">Economia</a></li>
						<li><a href="/rangos" class="text-center"><img class="center" src="/assets/img/iconosbarra/rangos.png">Rangos</a></li>
					  </ul>
					</li>
					<li><a href="https://shop.mithrandircraft.es/" class="text-center"><img class="center" src="/assets/img/iconosbarra/tienda.png">Tienda</a></li>
					<li><a href="/descargas" class="text-center"><img class="center" src="/assets/img/iconosbarra/descargas.png">Descargas</a></li>
					<li><a href="/imagenes" class="text-center"><img class="center" src="/assets/img/iconosbarra/imagenes.png">Imágenes</a></li>
					<li><a href="/faq" class="text-center"><img class="center" src="/assets/img/iconosbarra/faq.png">FAQ</a></li>
					<!--<li><a href="https://mithrandircraft.fandom.com/es/wiki/MithrandirCraft_Wiki" class="text-center"><img class="center" src="/assets/img/iconosbarra/foro.png">Wiki</a></li>-->
                    <li><a href="/rankingsurvival" class="text-center"><img class="center" src="/assets/img/iconosbarra/ranking.png">Ranking</a></li>
                    <li><a href="/baneados" class="text-center"><img class="center" src="/assets/img/iconosbarra/baneados.png">Baneados</a></li>
                    <li><a href="/marry" class="text-center"><img class="center" src="/assets/img/iconosbarra/bodas.png">Bodas</a></li>
                    <li><a href="/votar" class="text-center"><img class="center" src="/assets/img/iconosbarra/votar.png">Votar</a></li>
				  </ul>
				</nav>
			</div>
		</div> 
	</header>
    <br>
	<div class="text-center">
		<h1>Utilización sobre el sistema de Tickets</h1>
		<p>Última actualización: 11/02/22</p>
	</div>
	
	<div>
	<br>
		<br>	
		<h3> -- Instrucciones para abrir un reporte privado -- </h3>
		<blockquote>
		1. Para abrir un ticket, haz click en "Abrir Ticket" 📩  abajo del todo de este canal, por problema (1 ticket por persona).
2. Se abrirá un canal de texto privado y nuevo, a nombre de "#ticket-<número>" para tu reporte, donde solo puedes hablar tu y un Admin, en la sección de 
#〘 TICKETS ERRORES 〙, esta es la última sección abajo del todo en la lista de canales de este servidor. 
3. Sigue las pautas del siguiente apartado explicativo.
		</blockquote>
		<br>
		<h3> -- ¿Que significa "reproducir el problema consistentemente"? -- </h3>
		<blockquote>
			<p>1. Serías capaz de reproducir lo que has observado? En esencia podrías hacer que vuelva a ocurrir lo que has experimentado, y estás reportando, tantas veces como fuese necesario? 
2. En caso de que el punto 1 sea afirmativo, proporciona un listado de instrucciones o pasos para poder apreciar el problema. En caso de que el punto 1 sea negativo, simplemente explica por que te sería imposible, o detalla que eres incapaz de proporcionar los pasos.
El staff a cargo de tu reporte requiere de pasos para poder experimentar con el mismo problema que tu has observado. En casos donde el problema sea difícil de reproducir, puede aplicarse alguno de los "Casos específicos".</p>
		</blockquote>
		<br>
		<br>
		<h3> -- Casos específicos -- </h3>
		<blockquote>
		    <p>• Perdida de pertenencias (bloques en el mundo, objetos en el mundo, objetos en en inventario, objetos en contenedores, entidades, entidades vivas como mobs, animales...): Que los pasos de reproducción sean validados por un/a staff, dentro del ticket, será imprescindible para optar a recibir una compensación (como mínimo aproximada) de las perdidas. De no verificarse los pasos de reproducción del problema, no se restaurará ninguna pertenencia. Sabemos que aunque no haya pasos de reproducción del problema actualmente, puede seguir existiendo un problema derivado del servidor que puede llegar a descubrirse y solucionarse mas adelante, pero sin pasos concisos no seremos capaces de llegar a ese punto. De no proporcionarse pasos se asumirá que el problema derivó de comportamientos realizados por el/la jugador@ y/o comportamientos naturales (quizá imprevistos por el/la jugador@) del entorno de juego, puesto que ni el jugador ni el staff serían capaces de reproducir el problema.
En cualquier caso de perdida de pertenencias, no hay ninguna garantía por parte del servidor de que lo que hayas perdido se restaure, aún con pasos de reproducción proporcionados y válidos, aunque por lo general no debería haber problema para restaurar, como mínimo, una aproximación de lo que el/la jugador@ perdió.</p>
		</blockquote>
		<br>
		<br>
		<br>	
		<br>
	</div>


<!-- Footer -->
	<footer>
		<div class="row">
			<div class="col-10">&nbsp;Diseño y programación web original: Beemo, Arreglos: junaidjd43 y @Mangonels_, Pixel art: dghzdesign y @Mangonels_</div>
		</div>
	</footer><!-- footer -->


<script src="//www.google-analytics.com/analytics.js" async=""></script>
	<script src="/assets/js/jquery.min.js"></script>
	<script src="/assets/js/imagelightbox.min.js"></script>

	<script>
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-53895125-1', 'auto');
	  ga('send', 'pageview');

	</script>
	<script>
	$(document).ready(function() {
		var offset=250, // At what pixels show Back to Top Button
		scrollDuration=300; // Duration of scrolling to top
		    $(window).scroll(function() {
			if ($(this).scrollTop() > offset) {
		            $('.top').fadeIn(500); // Time(in Milliseconds) of appearing of the Button when scrolling down.
		            } else {
			$('.top').fadeOut(500); // Time(in Milliseconds) of disappearing of Button when scrolling up.
			}
		});

		// Smooth animation when scrolling
		$('.top').click(function(event) {
		event.preventDefault();
		        $('html, body').animate({
			    scrollTop: 0}, scrollDuration);
		            })
		});
	</script>
	<script>
	$( function() {
			// ACTIVITY INDICATOR
		var activityIndicatorOn = function() {
				$( '<div id="imagelightbox-loading"><div></div></div>' ).appendTo( 'body' );
			},
			activityIndicatorOff = function() {
				$( '#imagelightbox-loading' ).remove();
			},

			// ARROWS
			arrowsOn = function( instance, selector ) {
				var $arrows = $( '<button type="button" class="imagelightbox-arrow imagelightbox-arrow-left"></button><button type="button" class="imagelightbox-arrow imagelightbox-arrow-right"></button>' );
				$arrows.appendTo( 'body' );
				$arrows.on( 'click touchend', function( e ) {
					e.preventDefault();
					var $this	= $( this ),
						$target	= $( selector + '[href="' + $( '#imagelightbox' ).attr( 'src' ) + '"]' ),
						index	= $target.index( selector );
					if( $this.hasClass( 'imagelightbox-arrow-left' ) ) {
						index = index - 1;
						if( !$( selector ).eq( index ).length )
							index = $( selector ).length;
					}
					else {
						index = index + 1;
						if( !$( selector ).eq( index ).length )
							index = 0;
					}
					instance.switchImageLightbox( index );
					return false;
				});
			},
			arrowsOff = function() {
				$( '.imagelightbox-arrow' ).remove();
			};

		//	WITH ACTIVITY INDICATION
		$( 'a[data-imagelightbox="a"]' ).imageLightbox( {
			onLoadStart:	function() { activityIndicatorOn(); },
			onLoadEnd:		function() { activityIndicatorOff(); },
			onEnd:	 		function() { activityIndicatorOff(); }
		});
	});

</script>
</div>
</body>
</html>
