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
		<h1>Descarga el juego</h1>
	</div>
	<div class="row">
		<div class="col-12">
			<h3>Cliente Premium:</h3><br>
			<center><a href="https://minecraft.net/download"><img src="/assets/img/minecraft.png" class="biger"></a></center><br>
		</div>
		<div class="col-12">
			<h3>Clientes no Premium:</h3><br>
			<center><a href="https://skmedix.pl/es"><img src="/assets/img/sklauncher.png" class="biger"></a></center><br>
		</div>
		<div class="col-12">
			<h3>Resource Packs Oficiales (Texturas/Objetos/Modelos) [Música/Sonido]:</h3><br>
			<center><a href="https://drive.google.com/drive/folders/1zNFp2dHgLRqRxzBUfot1tTuWCWafK-ua?usp=sharing"><img src="/assets/img/400-x-400-pastel_17.png" class="big"></a></center><br>
		</div>
		<div class="col-12">
			<h3>Mejora tu fluidez de juego con OptiFine:</h3><br>
			<center><a href="http://optifine.net/downloads.php"><img src="/assets/img/optifine.png" class="biger"></a></center><br>
		</div>
		<div class="col-12">
			<h3>Ultimo mapa de MithrandirCraft Factions 1.13.2, (Cierre):</h3><br>
			<center><a href="https://drive.google.com/file/d/16WenNCnlPdvbFniQ7X-lhEwxa2Q5X0Lw/view?usp=sharing"><img src="/assets/img/400-x-400-pastel_19.png" class="big"></a></center><br>
		</div>	
		<div class="col-12">
			<h3>El mapa mas antiguo de MithrandirCraft (Factions), funciona en 1.5 (Pero no recordamos exactamente de que versión era, el servidor fue iniciado por primera vez en 1.2), antes de ser retirado:</h3><br>
			<center><a href="https://drive.google.com/file/d/1gJSTk7-GV1y91goQlLn3k-dDMiGa4s-w/view"><img src="/assets/img/400-x-400-pastel_19.png" class="big"></a></center><br>
			<br>
			<br>
			<br>
			<br>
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
