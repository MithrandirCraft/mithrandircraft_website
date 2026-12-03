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
<?php include'header.php'; ?>


	<div class="container">
	<div class="text-center">
		<h1>¡Vota por este servidor!</h1>
		<p>Recibirás una llave dentro del juego, que podrás usar para abrir cofres misteriosos!</p>
		<p>Si no estas conectado con el nombre que insertes a la hora de votar en un enlace, recibirás tus llaves al conectarte.</b></p>
		<p>Puedes cambiar las llaves que obtengas en <b>/warp cajas</b></p>
		<p>Prueba la interfaz con informacion personal y global de votos con: <b>/vote gui</b>
		<div class="row" style="margin-left:9%;">
			<div class="col-5">
				<table class="table">
						<tr><th scope="col"><a  target= "blank" href="https://servidoresdeminecraft.es/server/status/jJ1jIa3k/mithcraft.es">ServidoresDeMinecraft</a></th></tr>				
						<tr><th scope="col"><a  target="_blank" href="https://www.40servidoresmc.es/servidor.php?cod=1918">40ServidoresMC (Verificar con /votar40)</a></th></tr>
				</table>
			</div>
			<div class="col-5">
				<table class="table">
						<tr><th scope="col"><a  target="_blank" href="http://minecraft-mp.com/server/35093/vote/">Minecraft MP</a></th></tr>
						<tr><th scope="col"><a  target="_blank" href="http://www.planetminecraft.com/server/942320611725585/vote">PlanetMinecraft</a></th></tr>
						<tr><th scope="col"><a  target="_blank" href="https://es.namemc.com/server/play.mithrandircraft.es">NameMC</a></th></tr>						
				</table>
			</div>
		</div>
	</div>
		<div>
		<p>Por acumular 200 votos recibirás el rango VotosDiamante (VotosD)! El cuál contiene diversos perks, como el desbloqueo de varias flags en /claimflag
		<p>Por acumular 500 votos recibirás el rango VotosEsmeralda (VotosE)! El cuál contiene diversos perks, como el desbloqueo de varias flags en /claimflag

		<p>Los ranking de mayores votantes son visualizables en <b>/vote top</b></p>
		<p>Survival: Además en survival, cada vez que consigas votar 20 días seguidos en una o más páginas, o acumular una cantidad de 200 votos, recibirás 1 crédito de donación gratuito!</p>
		</div>


		<div class="row">
			<img class="footerimg" style="width: 100% !important;" src="assets/img/FooterMagma.png">
		</div>

<!-- Footer -->
	<footer>
		<div class="row">
			<div class="col-10">&nbsp;Diseño y programación web original: Beemo, Arreglos: junaidjd43 y @Mangonels_, Pixel art: dghzdesign y @Mangonels_</div>
		</div>
	</footer><!-- footer -->

</div>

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

</body>
</html>
